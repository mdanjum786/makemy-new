<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrCompany;
use App\Models\HrDocument;
use App\Models\HrDocumentTemplate;
use App\Services\HrTemplateRenderer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HrTemplateController extends Controller
{
    /** Templates of one company, grouped by document type */
    public function index(Request $request)
    {
        $companies = HrCompany::orderBy('name')->get();
        $company   = $companies->firstWhere('id', (int) $request->company)
            ?? $companies->firstWhere('is_default', true)
            ?? $companies->first();

        $templates = $company
            ? HrDocumentTemplate::where('hr_company_id', $company->id)->orderByDesc('is_default')->orderBy('name')->get()->groupBy('type')
            : collect();

        return view('admin.hr-template.index', compact('companies', 'company', 'templates'));
    }

    public function create(Request $request)
    {
        $company = HrCompany::findOrFail($request->company);
        $type    = array_key_exists($request->type, HrDocument::TYPES) ? $request->type : 'offer_letter';
        $starter = array_key_first(HrDocumentTemplate::STARTERS[$type]);

        $template = new HrDocumentTemplate([
            'hr_company_id' => $company->id,
            'type'          => $type,
            'name'          => HrDocumentTemplate::STARTERS[$type][$starter],
            'body'          => HrDocumentTemplate::starterBody($type, $starter),
            'is_default'    => !HrDocumentTemplate::where('hr_company_id', $company->id)->where('type', $type)->exists(),
        ]);

        return view('admin.hr-template.form', $this->formData($template, $company));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $template = HrDocumentTemplate::create($data);
        $this->syncDefault($template);

        return redirect()->route('admin.hr-template.index', ['company' => $template->hr_company_id])
            ->with('success', 'Template "' . $template->name . '" saved.');
    }

    public function edit($id)
    {
        $template = HrDocumentTemplate::with('company')->findOrFail($id);
        return view('admin.hr-template.form', $this->formData($template, $template->company));
    }

    public function update(Request $request, $id)
    {
        $template = HrDocumentTemplate::findOrFail($id);
        $template->update($this->validated($request, $template));
        $this->syncDefault($template);

        return redirect()->route('admin.hr-template.index', ['company' => $template->hr_company_id])
            ->with('success', 'Template "' . $template->name . '" updated.');
    }

    public function destroy($id)
    {
        $template = HrDocumentTemplate::findOrFail($id);
        $template->delete();
        return back()->with('success', 'Template deleted. Documents already saved keep their text.');
    }

    /** Create every starter template for a company (skips names that already exist) */
    public function installStarters($companyId)
    {
        $company = HrCompany::findOrFail($companyId);
        $added = 0;

        foreach (HrDocumentTemplate::STARTERS as $type => $starters) {
            $hasDefault = HrDocumentTemplate::where('hr_company_id', $company->id)->where('type', $type)->where('is_default', true)->exists();
            foreach ($starters as $key => $name) {
                $exists = HrDocumentTemplate::where('hr_company_id', $company->id)->where('type', $type)->where('name', $name)->exists();
                if ($exists) continue;

                HrDocumentTemplate::create([
                    'hr_company_id' => $company->id, 'type' => $type, 'name' => $name,
                    'body' => HrDocumentTemplate::starterBody($type, $key),
                    'is_default' => !$hasDefault,
                ]);
                $hasDefault = true;
                $added++;
            }
        }

        return redirect()->route('admin.hr-template.index', ['company' => $company->id])
            ->with('success', $added ? "$added starter template(s) added. Edit them to use this company's wording." : 'All starter templates already exist.');
    }

    // ── Helpers ──────────────────────────────────────────────────────

    private function formData(HrDocumentTemplate $template, HrCompany $company): array
    {
        $starters = [];
        $catalogs = [];
        foreach (array_keys(HrDocument::TYPES) as $type) {
            $starters[$type] = HrDocumentTemplate::starters($type);
            $catalogs[$type] = HrTemplateRenderer::catalog($type);
        }

        return compact('template', 'company', 'starters', 'catalogs');
    }

    private function validated(Request $request, ?HrDocumentTemplate $template = null): array
    {
        $data = $request->validate([
            'hr_company_id' => 'required|exists:hr_companies,id',
            'type'          => ['required', Rule::in(array_keys(HrDocument::TYPES))],
            'name'          => 'required|string|max:255',
            'body'          => 'required|string',
        ]);
        $data['is_default'] = $request->boolean('is_default');

        return $data;
    }

    /** Only one default template per company and type */
    private function syncDefault(HrDocumentTemplate $template): void
    {
        if ($template->is_default) {
            HrDocumentTemplate::where('hr_company_id', $template->hr_company_id)
                ->where('type', $template->type)
                ->where('id', '!=', $template->id)
                ->update(['is_default' => false]);
        }
    }
}
