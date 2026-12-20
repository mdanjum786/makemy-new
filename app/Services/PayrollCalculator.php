<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Salary maths for HR documents.
 *
 * - split():     one monthly total (gross or CTC) -> component rates, using the company's payroll settings
 * - slip():      component rates + days in month + LOP -> earned amounts, PF/ESIC/PT deductions and net pay
 * - monthDays(): days in a month for the configured basis (calendar / 30 / 26 / working days)
 */
class PayrollCalculator
{
    public const COMPONENT_TYPES = [
        'percent_gross' => '% of Gross',
        'percent_ctc'   => '% of CTC',
        'percent_basic' => '% of Basic (first row)',
        'fixed'         => 'Fixed amount',
        'balance'       => 'Balance (remaining amount)',
    ];

    public const DAYS_BASIS = [
        'calendar' => 'Calendar days (28 / 29 / 30 / 31)',
        'fixed_30' => 'Fixed 30 days',
        'fixed_26' => 'Fixed 26 days',
        'working'  => 'Working days (excluding weekly offs)',
    ];

    private array $s;

    public function __construct(?array $settings = null)
    {
        $this->s = self::normalize($settings);
    }

    public function settings(): array
    {
        return $this->s;
    }

    public static function defaults(): array
    {
        return [
            'input_mode' => 'gross',
            'components' => [
                ['label' => 'Basic Salary',         'type' => 'percent_gross', 'value' => 50,   'prorate' => '1', 'pf' => '1'],
                ['label' => 'House Rent Allowance', 'type' => 'percent_basic', 'value' => 40,   'prorate' => '1', 'pf' => '0'],
                ['label' => 'Conveyance Allowance', 'type' => 'fixed',         'value' => 1600, 'prorate' => '1', 'pf' => '0'],
                ['label' => 'Medical Allowance',    'type' => 'fixed',         'value' => 1250, 'prorate' => '1', 'pf' => '0'],
                ['label' => 'Special Allowance',    'type' => 'balance',       'value' => 0,    'prorate' => '1', 'pf' => '0'],
            ],
            'pf' => [
                'enabled'       => '1',
                'employee_pct'  => 12,
                'employer_pct'  => 13,      // 12% + admin/EDLI charges
                'ceiling'       => 15000,
                'apply_ceiling' => '0',     // '1' = PF on min(PF wages, ceiling)
            ],
            'esic' => [
                'enabled'      => '1',
                'employee_pct' => 0.75,
                'employer_pct' => 3.25,
                'gross_limit'  => 21000,    // applicable only when monthly gross <= limit
            ],
            'pt' => [
                'enabled'         => '1',
                'slabs'           => [
                    ['upto' => 7500,  'amount' => 0],
                    ['upto' => 10000, 'amount' => 175],
                    ['upto' => '',    'amount' => 200],   // blank = and above
                ],
                'february_amount' => 300,                 // top slab amount in February (blank = same)
            ],
            'gratuity' => ['enabled' => '1', 'pct' => 4.81],
            'bonus'    => ['enabled' => '0', 'pct' => 8.33], // statutory bonus as part of CTC
            'days_basis'  => 'calendar',
            'weekly_offs' => ['0'],                         // 0 = Sunday ... 6 = Saturday
        ];
    }

    /** Merge saved settings over defaults and coerce types */
    public static function normalize(?array $settings): array
    {
        $d = self::defaults();
        $s = $settings ?: [];

        $out = array_replace_recursive($d, array_intersect_key($s, $d));
        // Lists replace (not merge) so removed rows stay removed
        $out['components']  = array_values($s['components'] ?? $d['components']);
        $out['pt']['slabs'] = array_values($s['pt']['slabs'] ?? $d['pt']['slabs']);
        $out['weekly_offs'] = array_values($s['weekly_offs'] ?? $d['weekly_offs']);

        $out['components'] = array_values(array_filter(array_map(fn ($c) => [
            'label'   => trim($c['label'] ?? ''),
            'type'    => array_key_exists($c['type'] ?? '', self::COMPONENT_TYPES) ? $c['type'] : 'fixed',
            'value'   => (float) ($c['value'] ?? 0),
            'prorate' => (string) ($c['prorate'] ?? '1') === '1' ? '1' : '0',
            'pf'      => (string) ($c['pf'] ?? '0') === '1' ? '1' : '0',
        ], $out['components']), fn ($c) => $c['label'] !== ''));

        $out['pt']['slabs'] = array_values(array_filter(array_map(fn ($sl) => [
            'upto'   => ($sl['upto'] ?? '') === '' || $sl['upto'] === null ? '' : (float) $sl['upto'],
            'amount' => (float) ($sl['amount'] ?? 0),
        ], $out['pt']['slabs']), fn ($sl) => !($sl['upto'] === '' && $sl['amount'] == 0))); // drop blank rows
        usort($out['pt']['slabs'], fn ($a, $b) => ($a['upto'] === '' ? INF : $a['upto']) <=> ($b['upto'] === '' ? INF : $b['upto']));

        if (!array_key_exists($out['days_basis'], self::DAYS_BASIS)) $out['days_basis'] = 'calendar';

        return $out;
    }

    // ── Splitting a total into components ──────────────────────────────

    /**
     * Split a monthly amount into component rates.
     *
     * @param string $mode 'gross' (amount = gross salary) or 'ctc' (amount = cost to company)
     */
    public function split(float $amount, string $mode = 'gross'): array
    {
        if ($mode === 'ctc') {
            $gross = $this->grossForCtc($amount);
            $rows  = $this->splitGross($gross, $amount);
            // Put the rounding remainder into the balance row so CTC matches exactly
            $diff = round($amount - ($this->sum($rows) + $this->employerCost($rows)['total']));
            if ($diff != 0) $rows = $this->adjustBalance($rows, $diff);
        } else {
            $rows = $this->splitGross($amount, null);
        }

        $employer = $this->employerCost($rows);
        $gross    = $this->sum($rows);

        return [
            'earnings' => $rows,
            'gross'    => $gross,
            'employer' => $employer,
            'ctc'      => $gross + $employer['total'],
            'pf_on'    => $employer['pf'] > 0 || ($this->s['pf']['enabled'] === '1' && $this->pfWages($rows) > 0),
            'esic_on'  => $this->esicApplicable($gross),
        ];
    }

    private function splitGross(float $gross, ?float $ctc): array
    {
        $comps = $this->s['components'];
        $rows  = [];
        $basic = 0;

        foreach ($comps as $i => $c) {
            $amount = match ($c['type']) {
                'percent_gross' => $gross * $c['value'] / 100,
                'percent_ctc'   => ($ctc ?? $gross) * $c['value'] / 100,
                'percent_basic' => $basic * $c['value'] / 100,
                'fixed'         => $c['value'],
                default         => 0, // balance, filled below
            };
            $amount = round($amount);
            if ($i === 0) $basic = $amount;
            $rows[] = ['label' => $c['label'], 'amount' => $amount, 'prorate' => $c['prorate'], 'pf' => $c['pf'], 'type' => $c['type']];
        }

        $remaining = $gross - $this->sum($rows);

        if ($remaining >= 0) {
            return $this->adjustBalance($rows, $remaining);
        }

        // Small salaries: trim components from the bottom up (never Basic) until the total equals gross
        for ($i = count($rows) - 1; $i > 0 && $remaining < 0; $i--) {
            $cut = min($rows[$i]['amount'], -$remaining);
            $rows[$i]['amount'] -= $cut;
            $remaining += $cut;
        }
        if ($remaining < 0) $rows[0]['amount'] += $remaining;

        return $rows;
    }

    /** Add $diff to the balance row (or the last row when no balance row exists) */
    private function adjustBalance(array $rows, float $diff): array
    {
        if (!$rows) return $rows;
        $idx = count($rows) - 1;
        foreach ($rows as $i => $r) {
            if ($r['type'] === 'balance') $idx = $i;
        }
        $rows[$idx]['amount'] = max(0, $rows[$idx]['amount'] + $diff);
        return $rows;
    }

    /** Largest gross whose total cost to company does not exceed $ctc */
    private function grossForCtc(float $ctc): float
    {
        $lo = 0.0;
        $hi = $ctc;
        for ($i = 0; $i < 60; $i++) {
            $mid  = ($lo + $hi) / 2;
            $rows = $this->splitGross(floor($mid), $ctc);
            $cost = $this->sum($rows) + $this->employerCost($rows)['total'];
            if ($cost <= $ctc) $lo = $mid; else $hi = $mid;
        }
        return floor($lo);
    }

    /** Monthly employer contributions for full-month rates */
    public function employerCost(array $rows, ?float $esicGrossRate = null): array
    {
        $gross    = $this->sum($rows);
        $pfWages  = $this->pfWages($rows);
        $basic    = (float) ($rows[0]['amount'] ?? 0);

        $pf       = $this->s['pf']['enabled'] === '1' ? round($this->pfBase($pfWages) * $this->s['pf']['employer_pct'] / 100) : 0;
        $esic     = $this->esicApplicable($esicGrossRate ?? $gross) ? ceil($gross * $this->s['esic']['employer_pct'] / 100) : 0;
        $gratuity = $this->s['gratuity']['enabled'] === '1' ? round($basic * $this->s['gratuity']['pct'] / 100) : 0;
        $bonus    = $this->s['bonus']['enabled'] === '1' ? round($basic * $this->s['bonus']['pct'] / 100) : 0;

        return [
            'pf' => $pf, 'esic' => $esic, 'gratuity' => $gratuity, 'bonus' => $bonus,
            'total' => $pf + $esic + $gratuity + $bonus,
        ];
    }

    // ── Salary slip ───────────────────────────────────────────────────

    /**
     * @param array  $rates      [{label, amount (full-month rate), prorate, pf}]
     * @param array  $opts       month (Y-m), total_days, lop_days, extra_earnings[], other_deductions[], tds,
     *                           pt_override, pf_applicable, esic_applicable
     */
    public function slip(array $rates, array $opts): array
    {
        $month     = $opts['month'] ?? date('Y-m');
        $totalDays = (float) ($opts['total_days'] ?? 0) ?: $this->monthDays($month);
        $lopDays   = min(max(0, (float) ($opts['lop_days'] ?? 0)), $totalDays);
        $paidDays  = $totalDays - $lopDays;
        $ratio     = $totalDays > 0 ? $paidDays / $totalDays : 0;

        $earnings = [];
        foreach ($rates as $r) {
            if (trim($r['label'] ?? '') === '') continue;
            $rate = (float) ($r['amount'] ?? 0);
            $prorate = (string) ($r['prorate'] ?? '1') === '1';
            $earnings[] = [
                'label'   => $r['label'],
                'rate'    => $rate,
                'earned'  => $prorate ? round($rate * $ratio) : $rate,
                'pf'      => (string) ($r['pf'] ?? '0') === '1',
                'prorate' => $prorate,
            ];
        }
        foreach ((array) ($opts['extra_earnings'] ?? []) as $r) {
            if (trim($r['label'] ?? '') === '') continue;
            $earnings[] = ['label' => $r['label'], 'rate' => 0, 'earned' => round((float) ($r['amount'] ?? 0)), 'pf' => false, 'prorate' => false, 'extra' => true];
        }

        $grossRate   = array_sum(array_map(fn ($e) => $e['rate'], $earnings));
        $grossEarned = array_sum(array_map(fn ($e) => $e['earned'], $earnings));
        $pfWages     = array_sum(array_map(fn ($e) => $e['pf'] ? $e['earned'] : 0, $earnings));
        if (!$pfWages && $earnings && !array_filter($earnings, fn ($e) => $e['pf'])) {
            $pfWages = $earnings[0]['earned']; // nothing flagged: PF on the first row (Basic)
        }

        $pfOn   = ($opts['pf_applicable'] ?? $this->s['pf']['enabled']) == '1';
        $esicOn = ($opts['esic_applicable'] ?? '') === ''
            ? $this->esicApplicable($grossRate)
            : $opts['esic_applicable'] == '1';

        $pfBase  = $pfOn ? $this->pfBase($pfWages) : 0;
        $pfEmp   = round($pfBase * $this->s['pf']['employee_pct'] / 100);
        $esicEmp = $esicOn ? ceil($grossEarned * $this->s['esic']['employee_pct'] / 100) : 0;
        $pt      = ($opts['pt_override'] ?? '') !== '' && $opts['pt_override'] !== null
            ? (float) $opts['pt_override']
            : $this->professionalTax($grossEarned, $month);
        $tds     = (float) ($opts['tds'] ?? 0);

        $deductions = [];
        if ($pfOn)    $deductions[] = ['label' => 'Provident Fund (' . $this->pct($this->s['pf']['employee_pct']) . '%)', 'amount' => $pfEmp];
        if ($esicOn)  $deductions[] = ['label' => 'ESIC (' . $this->pct($this->s['esic']['employee_pct']) . '%)', 'amount' => $esicEmp];
        if ($pt > 0)  $deductions[] = ['label' => 'Professional Tax', 'amount' => $pt];
        if ($tds > 0) $deductions[] = ['label' => 'Income Tax (TDS)', 'amount' => $tds];
        foreach ((array) ($opts['other_deductions'] ?? []) as $r) {
            if (trim($r['label'] ?? '') === '') continue;
            $deductions[] = ['label' => $r['label'], 'amount' => round((float) ($r['amount'] ?? 0))];
        }
        $totalDeductions = array_sum(array_map(fn ($d) => $d['amount'], $deductions));

        $pfEr   = round($pfBase * $this->s['pf']['employer_pct'] / 100);
        $esicEr = $esicOn ? ceil($grossEarned * $this->s['esic']['employer_pct'] / 100) : 0;

        return [
            'month'            => $month,
            'total_days'       => $totalDays,
            'lop_days'         => $lopDays,
            'paid_days'        => $paidDays,
            'earnings'         => $earnings,
            'gross_rate'       => $grossRate,
            'gross_earned'     => $grossEarned,
            'pf_on'            => $pfOn,
            'esic_on'          => $esicOn,
            'pf_wages'         => $pfBase,
            'deductions'       => $deductions,
            'total_deductions' => $totalDeductions,
            'net_pay'          => $grossEarned - $totalDeductions,
            'employer'         => ['pf' => $pfEr, 'esic' => $esicEr, 'total' => $pfEr + $esicEr],
        ];
    }

    /** Days counted for salary in a month, by the configured basis */
    public function monthDays(string $month): int
    {
        try {
            $start = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay();
        } catch (\Exception $e) {
            $start = now()->startOfMonth();
        }

        return match ($this->s['days_basis']) {
            'fixed_30' => 30,
            'fixed_26' => 26,
            'working'  => $this->workingDays($start),
            default    => $start->daysInMonth,
        };
    }

    private function workingDays(Carbon $start): int
    {
        $offs  = array_map('intval', $this->s['weekly_offs']);
        $count = 0;
        for ($d = $start->copy(); $d->month === $start->month; $d->addDay()) {
            if (!in_array($d->dayOfWeek, $offs, true)) $count++;
        }
        return $count;
    }

    public function professionalTax(float $gross, string $month = ''): float
    {
        if ($this->s['pt']['enabled'] !== '1' || !$this->s['pt']['slabs']) return 0;

        $slabs  = $this->s['pt']['slabs'];
        $amount = (float) end($slabs)['amount'];
        foreach ($slabs as $slab) {
            if ($slab['upto'] === '' || $gross <= $slab['upto']) { $amount = (float) $slab['amount']; break; }
        }

        // e.g. Maharashtra: Rs 300 instead of 200 in February for the top slab
        $feb = $this->s['pt']['february_amount'];
        $top = (float) end($slabs)['amount'];
        if ($feb !== '' && $feb !== null && $amount > 0 && $amount == $top && str_ends_with($month, '-02')) {
            $amount = (float) $feb;
        }
        return $amount;
    }

    public function esicApplicable(float $grossRate): bool
    {
        return $this->s['esic']['enabled'] === '1'
            && $grossRate > 0
            && $grossRate <= (float) $this->s['esic']['gross_limit'];
    }

    private function pfBase(float $pfWages): float
    {
        return $this->s['pf']['apply_ceiling'] === '1'
            ? min($pfWages, (float) $this->s['pf']['ceiling'])
            : $pfWages;
    }

    private function pfWages(array $rows): float
    {
        $wages = 0;
        foreach ($rows as $i => $r) {
            // Rows flagged for PF; fall back to the first row (Basic) when none are flagged
            if (($r['pf'] ?? '0') === '1') $wages += (float) $r['amount'];
        }
        return $wages ?: (float) ($rows[0]['amount'] ?? 0);
    }

    private function sum(array $rows): float
    {
        return array_sum(array_map(fn ($r) => (float) ($r['amount'] ?? 0), $rows));
    }

    private function pct($v): string
    {
        return rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
    }
}
