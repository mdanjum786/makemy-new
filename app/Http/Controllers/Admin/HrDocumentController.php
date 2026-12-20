<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrCompany;
use App\Models\HrDocumentTemplate;
use App\Models\HrDocument;
use App\Models\User;
use App\Services\HrDocumentExporter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HrDocumentController extends Controller
{
    /** Employee columns on `users` that the document form can read and write back */
    private const PROFILE_FIELDS = [
        'employee_code', 'phone', 'father_name', 'address',
        'designation', 'department', 'date_of_joining', 'date_of_relieving',
        'pan_no', 'uan_no', 'esic_no', 'bank_name', 'bank_account_no', 'ifsc_code',
    ];

    /** Data keys whose previously used values are offered as suggestions in the form */
    private const SUGGEST_KEYS = [
        'designation', 'department', 'place_of_work', 'reporting_to', 'working_hours',
        'client', 'place', 'signatory_name', 'signatory_designation', 'location', 'bank_name',
    ];

    public function index(Request $request)
    {
        $documents = HrDocument::with(['company', 'user'])
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($request->company, fn ($q, $id) => $q->where('hr_company_id', $id))
            ->when($request->q, function ($q, $term) {
                $q->where(function ($q) use ($term) {
                    $q->where('employee_name', 'like', "%{$term}%")
                      ->orWhere('reference_no', 'like', "%{$term}%")
                      ->orWhere('title', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $companies = HrCompany::orderBy('name')->get();

        return view('admin.hr-document.index', compact('documents', 'companies'));
    }

    public function create(Request $request)
    {
        $type = array_key_exists($request->type, HrDocument::TYPES) ? $request->type : 'offer_letter';

        $document = new HrDocument([
            'type'         => $type,
            'issue_date'   => now(),
            'reference_no' => HrDocument::nextReferenceNo($type),
            'title'        => HrDocument::TITLES[$type][0],
            'data'         => $this->defaultData($type),
        ]);

        // Duplicate an existing document (same type) as a starting point
        if ($request->duplicate && $source = HrDocument::find($request->duplicate)) {
            $document = $source->replicate();
            $document->issue_date   = now();
            $document->reference_no = HrDocument::nextReferenceNo($source->type);
            $type = $source->type;

            // Duplicating a payslip: move to the following month and clear month-specific inputs
            if ($type === 'salary_slip') {
                $data = $document->data;
                $data['month'] = \Carbon\Carbon::parse(($data['month'] ?? date('Y-m')) . '-01')->addMonth()->format('Y-m');
                $data['lop_days'] = '0';
                $data['total_days'] = '';
                $data['extra_earnings'] = [];
                $data['pay_date'] = '';
                $document->data = $data;
            }
        }

        $document->hr_company_id = $document->hr_company_id
            ?: (HrCompany::find($request->company)?->id
            ?? optional(HrCompany::active()->orderByDesc('is_default')->first())->id);

        // Company wording: the requested template, else the company's default for this type
        if (!$request->duplicate && $document->hr_company_id) {
            $template = HrDocumentTemplate::where('hr_company_id', $document->hr_company_id)->where('type', $type)
                ->when($request->template, fn ($q, $id) => $q->whereKey($id), fn ($q) => $q->where('is_default', true))
                ->first();
            if ($template) {
                $document->data = array_merge($document->data ?? [], ['template_id' => (string) $template->id, 'template_body' => $template->body]);
            }
        }

        // Pre-select an employee coming from the user list
        $selectedUser = $request->user_id ? User::find($request->user_id) : null;
        if ($selectedUser && !$request->duplicate) {
            $document->user_id = $selectedUser->id;
            $document->employee_name = $selectedUser->name;
            $document->data = array_merge($document->data ?? [], array_filter($this->userPayload($selectedUser)));
        }

        return view('admin.hr-document.form', $this->formData($document, $type));
    }

    public function store(Request $request)
    {
        $attributes = $this->validated($request);
        $timestampOverrides = $this->timestampOverrides($attributes);
        $document   = HrDocument::create($attributes);
        $this->applyTimestampOverrides($document, $timestampOverrides);
        $this->syncProfile($request, $document);

        return redirect()->route('admin.hr-document.edit', $document->id)
            ->with('success', 'Document saved. Download it as PDF or Word from the buttons above.')
            ->with('download', $this->afterSaveDownload($request));
    }

    public function edit($id)
    {
        $document = HrDocument::findOrFail($id);
        return view('admin.hr-document.form', $this->formData($document, $document->type));
    }

    public function update(Request $request, $id)
    {
        $document = HrDocument::findOrFail($id);
        $attributes = $this->validated($request, $document);
        $timestampOverrides = $this->timestampOverrides($attributes);
        $document->update($attributes);
        $this->applyTimestampOverrides($document, $timestampOverrides);
        $this->syncProfile($request, $document);

        return redirect()->route('admin.hr-document.edit', $document->id)
            ->with('success', 'Document updated.')
            ->with('download', $this->afterSaveDownload($request));
    }

    public function destroy($id)
    {
        HrDocument::findOrFail($id)->delete();
        return back()->with('success', 'Document deleted.');
    }

    /** On-screen A4 preview with download buttons */
    public function print($id, HrDocumentExporter $exporter)
    {
        $document = HrDocument::with(['company', 'user'])->findOrFail($id);
        return view('admin.hr-document.print', $exporter->viewData($document, 'screen'));
    }

    /** Download as PDF or Word (.docx); both carry Author / Created / Modified properties */
    public function download($id, string $format, HrDocumentExporter $exporter)
    {
        $document = HrDocument::with(['company', 'user'])->findOrFail($id);

        [$contents, $mime] = match ($format) {
            'pdf'  => [$exporter->pdf($document), 'application/pdf'],
            'docx' => [$exporter->docx($document), 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            default => abort(404),
        };

        return response($contents, 200, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'attachment; filename="' . $exporter->filename($document, $format) . '"',
            'Content-Length'      => strlen($contents),
        ]);
    }

    /** "Save & Download PDF/Word" buttons: the format to download after redirecting */
    private function afterSaveDownload(Request $request): ?string
    {
        return in_array($request->input('after_save'), ['pdf', 'docx'], true) ? $request->input('after_save') : null;
    }

    /** Select2 AJAX: search users and return their employee details for prefill */
    public function users(Request $request)
    {
        $term  = trim((string) $request->q);
        $users = User::query()
            ->when($term !== '', function ($q) use ($term) {
                $q->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                      ->orWhere('email', 'like', "%{$term}%")
                      ->orWhere('employee_code', 'like', "%{$term}%")
                      ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
            ->limit(30)
            ->get();

        return response()->json([
            'results' => $users->map(fn (User $u) => [
                'id'   => $u->id,
                'text' => $u->name . ' (' . $u->email . ')' . ($u->employee_code ? ' – ' . $u->employee_code : ''),
                'user' => ['name' => $u->name] + $this->userPayload($u),
            ]),
        ]);
    }

    // ── Helpers ──────────────────────────────────────────────────────

    private function formData(HrDocument $document, string $type): array
    {
        $companies = HrCompany::where('status', true)
            ->orWhere('id', $document->hr_company_id)
            ->orderBy('name')
            ->get();

        // Terms template per company, so switching company can reload its terms
        $companyTerms = $companies->mapWithKeys(fn ($c) => [$c->id => $c->termsTemplate()]);

        // Company wording templates for this document type, so switching company reloads them
        $templates = HrDocumentTemplate::where('type', $type)->whereIn('hr_company_id', $companies->pluck('id'))
            ->orderByDesc('is_default')->orderBy('name')->get(['id', 'hr_company_id', 'name', 'body', 'is_default'])
            ->groupBy('hr_company_id');

        return [
            'document'     => $document,
            'type'         => $type,
            'companies'    => $companies,
            'companyTerms' => $companyTerms,
            'templates'    => $templates,
            'suggestions'  => $this->suggestions(),
            'selectedUser' => $document->user_id ? User::find($document->user_id) : null,
        ];
    }

    private function validated(Request $request, ?HrDocument $document = null): array
    {
        $type = $document->type ?? $request->input('type');
        $experience = $type === 'experience_letter' ? 'required' : 'nullable';

        $validated = $request->validate([
            'type'          => ['required', Rule::in(array_keys(HrDocument::TYPES))],
            'hr_company_id' => 'required|exists:hr_companies,id',
            'user_id'       => 'nullable|exists:users,id',
            'title'         => 'required|string|max:255',
            'reference_no'  => 'nullable|string|max:100',
            'issue_date'    => 'nullable|date',
            'employee_name' => 'required|string|max:255',
            'author'        => 'nullable|string|max:255',
            'created_at'    => 'sometimes|required|date_format:Y-m-d\TH:i,Y-m-d\TH:i:s',
            'updated_at'    => 'sometimes|required|date_format:Y-m-d\TH:i,Y-m-d\TH:i:s',
            'data'          => 'nullable|array',
            'data.email'    => 'nullable|email',
            'data.show_watermark_style' => ['nullable', Rule::in(array_keys(HrDocument::WATERMARK_STYLES))],
            'data.joining_date'   => $experience . '|date',
            'data.relieving_date' => $experience . '|date|after_or_equal:data.joining_date',
            'data.designation'    => $experience . '|string|max:255',
            'data.template_id'    => ['nullable', Rule::exists('hr_document_templates', 'id')
                ->where('hr_company_id', $request->input('hr_company_id'))->where('type', $type)],
            'data.month'          => ['nullable', 'regex:/^\d{4}-\d{2}$/'],
            'data.lop_days'       => 'nullable|numeric|min:0|max:31',
            'data.total_days'     => 'nullable|numeric|min:1|max:31',
        ], [], [
            'data.joining_date' => 'date of joining', 'data.relieving_date' => 'last working day',
            'data.designation' => 'designation', 'data.template_id' => 'template',
        ]);

        $data = $request->input('data', []);

        // Drop empty dynamic rows so totals and printouts stay clean
        foreach (['earnings', 'other_deductions', 'extra_earnings'] as $key) {
            if (isset($data[$key])) {
                $data[$key] = array_values(array_filter($data[$key], fn ($r) => trim($r['label'] ?? '') !== ''));
            }
        }
        if (isset($data['salary_sections'])) {
            $data['salary_sections'] = array_values(array_map(function ($s) {
                $s['rows'] = array_values(array_filter($s['rows'] ?? [], fn ($r) => trim($r['label'] ?? '') !== ''));
                return $s;
            }, array_filter($data['salary_sections'], fn ($s) => trim($s['title'] ?? '') !== '' || !empty($s['rows']))));
        }

        // Checkboxes: hidden "0" input + checkbox "1"
        foreach (['show_confidential', 'show_signature', 'show_stamp', 'show_watermark', 'include_annexure', 'include_agreement', 'include_acceptance', 'show_employer', 'show_rate', 'computer_generated'] as $flag) {
            if (array_key_exists($flag, $data)) $data[$flag] = (string) $data[$flag] === '1' ? '1' : '0';
        }

        // Payslips keep the payroll rules they were calculated with
        if (($document->type ?? $validated['type']) === 'salary_slip') {
            foreach ($data['earnings'] ?? [] as $i => $row) {
                $data['earnings'][$i]['prorate'] = (string) ($row['prorate'] ?? '0') === '1' ? '1' : '0';
                $data['earnings'][$i]['pf']      = (string) ($row['pf'] ?? '0') === '1' ? '1' : '0';
            }
            $data['payroll'] = HrCompany::find($validated['hr_company_id'])->payroll()->settings();
        }

        // Standard (built-in) wording selected: drop any template text
        if (empty($data['template_id'])) {
            $data['template_id'] = '';
            $data['template_body'] = '';
        }

        $validated['data'] = $data;

        // A type change on edit is not supported: the field set differs per type
        if ($document) unset($validated['type']);

        return $validated;
    }

    /** Remove timestamp overrides from mass assignment and apply them explicitly. */
    private function timestampOverrides(array &$attributes): array
    {
        $overrides = [];
        foreach (['created_at', 'updated_at'] as $column) {
            if (array_key_exists($column, $attributes)) {
                $overrides[$column] = $attributes[$column];
                unset($attributes[$column]);
            }
        }

        return $overrides;
    }

    /** Persist user-selected timestamps without Eloquent replacing updated_at. */
    private function applyTimestampOverrides(HrDocument $document, array $overrides): void
    {
        if (!$overrides) return;

        $document->timestamps = false;
        try {
            $document->forceFill($overrides)->save();
        } finally {
            $document->timestamps = true;
        }
    }

    /** Write the employee details back to the selected user when asked */
    private function syncProfile(Request $request, HrDocument $document): void
    {
        if (!$document->user_id || !$request->boolean('save_to_profile')) return;

        $data    = $document->data ?? [];
        $profile = [];
        foreach (self::PROFILE_FIELDS as $field) {
            $key = match ($field) {
                'date_of_joining'   => 'joining_date',
                'date_of_relieving' => 'relieving_date',
                default             => $field,
            };
            if (!empty($data[$key])) $profile[$field] = $data[$key];
        }

        if ($profile) User::whereKey($document->user_id)->update($profile);
    }

    /** User columns mapped to document data keys */
    private function userPayload(User $u): array
    {
        return [
            'email'          => $u->email,
            'employee_code'  => $u->employee_code,
            'phone'          => $u->phone,
            'father_name'    => $u->father_name,
            'address'        => $u->address,
            'designation'    => $u->designation,
            'department'     => $u->department,
            'joining_date'   => optional($u->date_of_joining)->format('Y-m-d'),
            'relieving_date' => optional($u->date_of_relieving)->format('Y-m-d'),
            'pan_no'          => $u->pan_no,
            'uan_no'          => $u->uan_no,
            'esic_no'         => $u->esic_no,
            'bank_name'       => $u->bank_name,
            'bank_account_no' => $u->bank_account_no,
            'ifsc_code'       => $u->ifsc_code,
        ];
    }

    /** Previously used values for the select-or-type fields */
    private function suggestions(): array
    {
        $out = array_fill_keys(self::SUGGEST_KEYS, []);
        $out['earning_labels']   = ['Basic Salary', 'House Rent Allowance', 'Conveyance Allowance', 'Special Allowance', 'Medical Allowance', 'Other Allowance'];
        $out['annexure_labels']  = ['Basic Salary', 'House Rent Allowance', 'Special Allowance', 'Statutory Bonus', "Company's Contribution to ESI", "Company's Contribution to PF", 'Gratuity', 'Performance Incentive'];
        $out['section_titles']   = ['Annual Fixed Compensation', 'Statutory Components', 'Retiral Benefits', 'Variable Pay'];
        $out['department']       = ['Human Resources', 'Finance & Accounts', 'Operations', 'Sales', 'Marketing', 'Information Technology', 'Content Engineering', 'Customer Support'];
        $out['working_hours']    = ['42.5 hours a week', '45 hours a week', '48 hours a week', '9 hours a day'];
        $out['extra_earning_labels'] = ['Incentive', 'Overtime', 'Arrears', 'Bonus', 'Reimbursement', 'Night Shift Allowance'];
        $out['deduction_labels']     = ['Salary Advance', 'Loan Recovery', 'Labour Welfare Fund', 'Canteen', 'Notice Period Recovery'];
        $out['bank_name']            = ['State Bank of India', 'HDFC Bank', 'ICICI Bank', 'Axis Bank', 'Punjab National Bank', 'Kotak Mahindra Bank'];

        foreach (['designation', 'department'] as $col) {
            $out[$col] = array_merge($out[$col], User::whereNotNull($col)->distinct()->pluck($col)->all());
        }

        HrDocument::select('data')->latest()->limit(500)->get()->each(function ($doc) use (&$out) {
            foreach (self::SUGGEST_KEYS as $key) {
                if (!empty($doc->data[$key]) && is_string($doc->data[$key])) $out[$key][] = $doc->data[$key];
            }
            foreach ($doc->data['earnings'] ?? [] as $row) {
                if (!empty($row['label'])) $out['earning_labels'][] = $row['label'];
            }
            foreach ($doc->data['salary_sections'] ?? [] as $section) {
                if (!empty($section['title'])) $out['section_titles'][] = $section['title'];
                foreach ($section['rows'] ?? [] as $row) {
                    if (!empty($row['label'])) $out['annexure_labels'][] = $row['label'];
                }
            }
        });

        $out['author'] = array_merge(
            [optional(auth()->user())->name],
            HrDocument::whereNotNull('author')->distinct()->pluck('author')->all()
        );

        foreach (HrCompany::all() as $c) {
            if ($c->signatory_name) $out['author'][] = $c->signatory_name;
            if ($c->city) $out['place'][] = $c->city;
            if ($c->signatory_name) $out['signatory_name'][] = $c->signatory_name;
            if ($c->signatory_designation) $out['signatory_designation'][] = $c->signatory_designation;
        }

        return array_map(fn ($values) => array_values(array_unique(array_filter($values))), $out);
    }

    /** Sensible starting values per document type */
    private function defaultData(string $type): array
    {
        $common = [
            'show_confidential' => '1',
            'show_signature'    => '1',
            'show_stamp'        => '0',
            'show_watermark'    => '0',
            'show_watermark_style' => 'diagonal',
        ];

        return $common + match ($type) {
            'offer_letter' => [
                'probation_months'      => '6',
                'probation_notice_days' => '15',
                'notice_period_days'    => '30',
                'working_hours'         => '42.5 hours a week',
                'retirement_age'        => '60',
                'non_compete_months'    => '12',
                'include_annexure'      => '1',
                'include_agreement'     => '1',
                'include_acceptance'    => '1',
                'salary_sections'       => [
                    ['title' => 'Annual Fixed Compensation', 'rows' => [
                        ['label' => 'Basic Salary', 'amount' => ''],
                        ['label' => 'House Rent Allowance', 'amount' => ''],
                    ]],
                    ['title' => 'Statutory Components', 'rows' => [
                        ['label' => 'Statutory Bonus*', 'amount' => ''],
                        ['label' => "Company's Contribution to ESI", 'amount' => ''],
                        ['label' => "Company's Contribution to PF", 'amount' => ''],
                    ]],
                    ['title' => 'Retiral Benefits', 'rows' => [
                        ['label' => 'Gratuity', 'amount' => ''],
                    ]],
                ],
                'salary_notes' => "The company's contribution to PF and ESI shall be deducted & deposited with PF and ESI Authorities, along with the employee's contribution as per the statutory requirements.\n*This component will be paid on monthly pro rata basis along with component of section A (if applicable).\nTax shall be deducted as per Income Tax rules & statutory requirements.\nIn addition to above mentioned compensation, you will be eligible for company provided insurance benefits as per Company's prevailing policy.",
            ],
            'experience_letter' => [
                'letter_mode'    => 'experience_relieving',
                'closing_remark' => 'Your contributions to the organization will always be appreciated.',
                'wishes'         => 'We wish you all the best in your future endeavors.',
            ],
            'salary_structure' => [
                'pf_applicable'     => '1',
                'esic_applicable'   => '0',
                'pf_employee_pct'   => '12',
                'esic_employee_pct' => '0.75',
                'pf_employer_pct'   => '13',
                'esic_employer_pct' => '3.25',
                'gratuity_pct'      => '5',
                'professional_tax'  => '200',
                'pt_note'           => 'NIL for women up to gross Rs. 25,000/-',
                'earnings'          => [
                    ['label' => 'Basic Salary', 'amount' => ''],
                    ['label' => 'HRA', 'amount' => ''],
                ],
                'other_deductions'  => [],
            ],
            'salary_slip' => [
                'month'              => now()->subMonth()->format('Y-m'),
                'lop_days'           => '0',
                'total_days'         => '',
                'pay_date'           => '',
                'payment_mode'       => 'Bank Transfer',
                'pf_applicable'      => '1',
                'esic_applicable'    => '',
                'tds'                => '',
                'pt_override'        => '',
                'earnings'           => [],
                'extra_earnings'     => [],
                'other_deductions'   => [],
                'show_rate'          => '1',
                'show_employer'      => '0',
                'computer_generated' => '1',
            ],
            default => [],
        };
    }
}
