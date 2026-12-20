<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrCompany;
use App\Models\HrDocument;
use App\Services\PayrollCalculator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HrPayrollController extends Controller
{
    /** Payroll settings page (one set of rules per company) */
    public function settings(Request $request)
    {
        $companies = HrCompany::orderBy('name')->get();
        $company   = $companies->firstWhere('id', (int) $request->company)
            ?? $companies->firstWhere('is_default', true)
            ?? $companies->first();

        $settings = PayrollCalculator::normalize($company?->payroll_settings);

        return view('admin.hr-payroll.settings', compact('companies', 'company', 'settings'));
    }

    public function updateSettings(Request $request, $companyId)
    {
        $company = HrCompany::findOrFail($companyId);

        if ($request->boolean('reset')) {
            $company->update(['payroll_settings' => null]);
            return redirect()->route('admin.hr-payroll.settings', ['company' => $company->id])
                ->with('success', 'Payroll settings reset to defaults.');
        }

        $request->validate([
            'settings'                       => 'required|array',
            'settings.components'            => 'required|array|min:1',
            'settings.components.*.label'    => 'nullable|string|max:100',
            'settings.components.*.type'     => ['required', Rule::in(array_keys(PayrollCalculator::COMPONENT_TYPES))],
            'settings.components.*.value'    => 'nullable|numeric|min:0',
            'settings.days_basis'            => ['required', Rule::in(array_keys(PayrollCalculator::DAYS_BASIS))],
            'settings.pf.employee_pct'       => 'required|numeric|min:0|max:100',
            'settings.pf.employer_pct'       => 'required|numeric|min:0|max:100',
            'settings.pf.ceiling'            => 'nullable|numeric|min:0',
            'settings.esic.employee_pct'     => 'required|numeric|min:0|max:100',
            'settings.esic.employer_pct'     => 'required|numeric|min:0|max:100',
            'settings.esic.gross_limit'      => 'nullable|numeric|min:0',
            'settings.pt.slabs.*.upto'       => 'nullable|numeric|min:0',
            'settings.pt.slabs.*.amount'     => 'nullable|numeric|min:0',
            'settings.pt.february_amount'    => 'nullable|numeric|min:0',
            'settings.gratuity.pct'          => 'nullable|numeric|min:0|max:100',
            'settings.bonus.pct'             => 'nullable|numeric|min:0|max:100',
        ]);

        $settings = $request->input('settings');
        $settings['weekly_offs'] = $settings['weekly_offs'] ?? [];

        $company->update(['payroll_settings' => PayrollCalculator::normalize($settings)]);

        return redirect()->route('admin.hr-payroll.settings', ['company' => $company->id])
            ->with('success', 'Payroll settings saved for ' . $company->name . '.');
    }

    /**
     * JSON: split one monthly amount into components.
     * format=annexure returns annual Annexure I sections for offer letters.
     * Optional `settings` lets the settings page preview unsaved rules.
     */
    public function split(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'mode'   => 'required|in:gross,ctc',
        ]);

        $calc   = $this->calculator($request);
        $result = $calc->split((float) $request->amount, $request->mode);
        $s      = $calc->settings();

        $result['settings'] = [
            'pf_employee_pct'   => $s['pf']['employee_pct'],
            'pf_employer_pct'   => $s['pf']['employer_pct'],
            'esic_employee_pct' => $s['esic']['employee_pct'],
            'esic_employer_pct' => $s['esic']['employer_pct'],
            'gratuity_pct'      => $s['gratuity']['enabled'] === '1' ? $s['gratuity']['pct'] : 0,
        ];
        $result['professional_tax'] = $calc->professionalTax($result['gross']);

        if ($request->input('format') === 'annexure') {
            $result['annexure'] = $this->annexure($result, (float) $request->input('annual_ctc', $result['ctc'] * 12));
        }

        return response()->json($result);
    }

    /** JSON: live salary slip preview for the document form */
    public function slipPreview(Request $request)
    {
        $data = (array) $request->input('data', []);
        $calc = $this->calculator($request);

        $slip = $calc->slip((array) ($data['earnings'] ?? []), [
            'month'            => $data['month'] ?? date('Y-m'),
            'total_days'       => $data['total_days'] ?? null,
            'lop_days'         => $data['lop_days'] ?? 0,
            'extra_earnings'   => $data['extra_earnings'] ?? [],
            'other_deductions' => $data['other_deductions'] ?? [],
            'tds'              => $data['tds'] ?? 0,
            'pt_override'      => $data['pt_override'] ?? '',
            'pf_applicable'    => $data['pf_applicable'] ?? '1',
            'esic_applicable'  => $data['esic_applicable'] ?? '',
        ]);

        $slip['auto_days']   = $calc->monthDays($data['month'] ?? date('Y-m'));
        $slip['days_basis']  = PayrollCalculator::DAYS_BASIS[$calc->settings()['days_basis']];
        $slip['net_words']   = HrDocument::amountInWords($slip['net_pay']);

        return response()->json($slip);
    }

    // ── Helpers ──────────────────────────────────────────────────────

    private function calculator(Request $request): PayrollCalculator
    {
        if (is_array($request->input('settings'))) {
            return new PayrollCalculator($request->input('settings'));
        }
        $company = HrCompany::find($request->input('hr_company_id', $request->input('company_id')));
        return new PayrollCalculator($company?->payroll_settings);
    }

    /** Annual Annexure I sections from a monthly split; rounding goes into the last fixed row */
    private function annexure(array $split, float $annualCtc): array
    {
        $fixed = array_map(fn ($r) => ['label' => $r['label'], 'amount' => $r['amount'] * 12], $split['earnings']);
        $er    = $split['employer'];

        $statutory = [];
        if ($er['bonus'] > 0) $statutory[] = ['label' => 'Statutory Bonus*', 'amount' => $er['bonus'] * 12];
        if ($er['esic'] > 0)  $statutory[] = ['label' => "Company's Contribution to ESI", 'amount' => $er['esic'] * 12];
        if ($er['pf'] > 0)    $statutory[] = ['label' => "Company's Contribution to PF", 'amount' => $er['pf'] * 12];

        $retiral = $er['gratuity'] > 0 ? [['label' => 'Gratuity', 'amount' => $er['gratuity'] * 12]] : [];

        $total = array_sum(array_column($fixed, 'amount')) + array_sum(array_column($statutory, 'amount')) + array_sum(array_column($retiral, 'amount'));
        if ($fixed && round($annualCtc - $total) != 0) {
            $fixed[count($fixed) - 1]['amount'] += round($annualCtc - $total);
        }

        return array_values(array_filter([
            ['title' => 'Annual Fixed Compensation', 'rows' => $fixed],
            ['title' => 'Statutory Components', 'rows' => $statutory],
            ['title' => 'Retiral Benefits', 'rows' => $retiral],
        ], fn ($s) => $s['rows']));
    }
}
