<?php

namespace App\Models;

use App\Services\PayrollCalculator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrDocument extends Model
{
    use HasFactory;

    protected $table = 'hr_documents';

    public const TYPES = [
        'offer_letter'      => 'Offer / Appointment Letter',
        'experience_letter' => 'Experience / Relieving Letter',
        'salary_structure'  => 'Salary Structure (CTC Breakup)',
        'salary_slip'       => 'Salary Slip (Payslip)',
    ];

    /** Selectable titles per type (the field also accepts free text) */
    public const TITLES = [
        'offer_letter'      => ['Appointment Letter', 'Offer Letter', 'Offer cum Appointment Letter'],
        'experience_letter' => ['Experience and Relieving Letter', 'Experience Letter', 'Relieving Letter'],
        'salary_structure'  => ['Salary Structure', 'CTC Breakup', 'Salary Annexure'],
        'salary_slip'       => ['Salary Slip', 'Payslip', 'Pay Slip'],
    ];

    /** Reference number prefixes per type */
    public const PREFIX = [
        'offer_letter'      => 'OL',
        'experience_letter' => 'EXP',
        'salary_structure'  => 'SAL',
        'salary_slip'       => 'PS',
    ];

    public const WATERMARK_STYLES = [
        'diagonal' => 'Large diagonal across page',
        'center'   => 'Large centered text',
        'pattern'  => 'Repeated diagonal pattern',
        'top'      => 'Small at top center',
        'bottom'   => 'Small at bottom center',
    ];

    protected $fillable = [
        'type',
        'hr_company_id',
        'user_id',
        'title',
        'reference_no',
        'issue_date',
        'employee_name',
        'author',
        'data',
    ];

    protected $casts = [
        'data'       => 'array',
        'issue_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(HrCompany::class, 'hr_company_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /** Read a value out of the JSON data with a default */
    public function field(string $key, $default = null)
    {
        $value = data_get($this->data, $key);
        return ($value === null || $value === '') ? $default : $value;
    }

    public static function nextReferenceNo(string $type): string
    {
        $prefix = self::PREFIX[$type] ?? 'HR';
        $count  = self::where('type', $type)->count() + 1;
        return $prefix . '/' . date('Y') . '/' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /** Replace {placeholders} inside an HTML/text template */
    public function fillPlaceholders(?string $template): string
    {
        return app(\App\Services\HrTemplateRenderer::class)->fillText($this, $template);
    }

    /**
     * Offer letter Annexure: sections of {title, rows[{label, amount}]} with totals.
     * Amounts are annual.
     */
    public function annexure(): array
    {
        $sections = [];
        $grand    = 0;
        foreach ((array) $this->field('salary_sections', []) as $i => $section) {
            $rows = array_values(array_filter((array) ($section['rows'] ?? []), fn ($r) => trim($r['label'] ?? '') !== ''));
            if (!$rows && trim($section['title'] ?? '') === '') continue;

            $total = array_sum(array_map(fn ($r) => (float) ($r['amount'] ?? 0), $rows));
            $grand += $total;
            $sections[] = [
                'letter' => chr(65 + count($sections)),              // A, B, C ...
                'title'  => $section['title'] ?? '',
                'rows'   => $rows,
                'total'  => $total,
            ];
        }

        return ['sections' => $sections, 'total' => $grand];
    }

    /** Annual CTC: manual value if entered, else annexure total */
    public function annualCtc(): float
    {
        $manual = (float) $this->field('annual_ctc', 0);
        return $manual > 0 ? $manual : $this->annexure()['total'];
    }

    /**
     * Monthly salary structure (NBS style). Mirrors the JS calculator in the form.
     */
    public function salaryBreakup(): array
    {
        $earnings = array_values(array_filter((array) $this->field('earnings', []), fn ($r) => trim($r['label'] ?? '') !== ''));
        $gross    = array_sum(array_map(fn ($r) => (float) ($r['amount'] ?? 0), $earnings));

        // PF base: the first earning row (Basic) unless an explicit base is given
        $pfBase = (float) $this->field('pf_base', $earnings[0]['amount'] ?? 0);

        $pfOn   = $this->field('pf_applicable', '1') == '1';
        $esicOn = $this->field('esic_applicable', '0') == '1';

        $pfEmp    = $pfOn   ? round($pfBase * (float) $this->field('pf_employee_pct', 12) / 100) : 0;
        $esicEmp  = $esicOn ? round($gross * (float) $this->field('esic_employee_pct', 0.75) / 100) : 0;
        $pt       = (float) $this->field('professional_tax', 0);
        $otherDed = array_values(array_filter((array) $this->field('other_deductions', []), fn ($r) => trim($r['label'] ?? '') !== ''));
        $otherSum = array_sum(array_map(fn ($r) => (float) ($r['amount'] ?? 0), $otherDed));

        $totalDeductions = $pfEmp + $esicEmp + $pt + $otherSum;

        $pfEr      = $pfOn   ? round($pfBase * (float) $this->field('pf_employer_pct', 13) / 100) : 0;
        $esicEr    = $esicOn ? round($gross * (float) $this->field('esic_employer_pct', 3.25) / 100) : 0;
        $gratuity  = round($pfBase * (float) $this->field('gratuity_pct', 5) / 100);
        $employer  = $pfEr + $esicEr + $gratuity;

        $ctcCalculated = $gross + $employer;
        $ctcMonth      = (float) $this->field('ctc_month', $ctcCalculated);

        return [
            'earnings'         => $earnings,
            'gross'            => $gross,
            'pf_on'            => $pfOn,
            'esic_on'          => $esicOn,
            'pf_employee'      => $pfEmp,
            'esic_employee'    => $esicEmp,
            'professional_tax' => $pt,
            'other_deductions' => $otherDed,
            'total_deductions' => $totalDeductions,
            'take_home'        => $gross - $totalDeductions,
            'pf_employer'      => $pfEr,
            'esic_employer'    => $esicEr,
            'gratuity'         => $gratuity,
            'employer_total'   => $employer,
            'ctc_month'        => $ctcMonth,
            'ctc_calculated'   => $ctcCalculated,
            'difference'       => $ctcMonth - $ctcCalculated,
        ];
    }

    /**
     * Salary slip figures. Uses the payroll settings captured when the slip was saved,
     * so later changes to the company settings don't alter issued slips.
     */
    public function slip(): array
    {
        $calc = new PayrollCalculator($this->field('payroll') ?: optional($this->company)->payroll_settings);

        return $calc->slip((array) $this->field('earnings', []), [
            'month'            => $this->field('month', date('Y-m')),
            'total_days'       => $this->field('total_days'),
            'lop_days'         => $this->field('lop_days', 0),
            'extra_earnings'   => $this->field('extra_earnings', []),
            'other_deductions' => $this->field('other_deductions', []),
            'tds'              => $this->field('tds', 0),
            'pt_override'      => $this->field('pt_override', ''),
            'pf_applicable'    => $this->field('pf_applicable', '1'),
            'esic_applicable'  => $this->field('esic_applicable', ''),
        ]);
    }

    public static function formatDate($date, string $format = 'F d, Y'): string
    {
        if (!$date) return '';
        try {
            return Carbon::parse($date)->format($format);
        } catch (\Exception $e) {
            return (string) $date;
        }
    }

    public static function money($amount): string
    {
        return number_format((float) $amount, 0);
    }

    /** Indian-system amount in words, e.g. "Two Lakh, Seventy-Seven Thousand, One Hundred and Seventy-Six Rupees Only" */
    public static function amountInWords($amount): string
    {
        $num = (int) round((float) $amount);
        if ($num <= 0) return 'Zero Rupees Only';
        return self::numberToWords($num) . ' Rupees Only';
    }

    private static function numberToWords(int $num): string
    {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
            'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $twoDigits = function (int $n) use ($ones, $tens): string {
            if ($n < 20) return $ones[$n];
            return $tens[intdiv($n, 10)] . ($n % 10 ? '-' . $ones[$n % 10] : '');
        };

        $parts = [];
        foreach ([[10000000, 'Crore'], [100000, 'Lakh'], [1000, 'Thousand']] as [$div, $label]) {
            if ($num >= $div) {
                $chunk = intdiv($num, $div);
                // the crore chunk can exceed 99, so run it through the same rules
                $parts[] = ($chunk > 99 ? self::numberToWords($chunk) : $twoDigits($chunk)) . ' ' . $label;
                $num %= $div;
            }
        }
        if ($num >= 100) {
            $hundreds = intdiv($num, 100);
            $num %= 100;
            $parts[] = $ones[$hundreds] . ' Hundred' . ($num ? ' and ' . $twoDigits($num) : '');
        } elseif ($num > 0) {
            $parts[] = $twoDigits($num);
        }

        return implode(', ', $parts);
    }
}
