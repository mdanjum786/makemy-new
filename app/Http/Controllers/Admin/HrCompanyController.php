<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrCompany;
use Illuminate\Http\Request;

class HrCompanyController extends Controller
{
    /** Upload inputs => DB column */
    private const FILES = [
        'logo'      => 'logo_path',
        'signature' => 'signature_path',
        'stamp'     => 'stamp_path',
    ];

    public function index()
    {
        $companies = HrCompany::withCount('documents')->latest()->get();
        return view('admin.hr-company.index', compact('companies'));
    }

    public function create()
    {
        $defaultTerms = HrCompany::builtInTerms();
        return view('admin.hr-company.form', compact('defaultTerms'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->handleUploads($request, $data);

        if ($data['is_default']) {
            HrCompany::query()->update(['is_default' => false]);
        }

        HrCompany::create($data);

        return redirect()->route('admin.hr-company.index')
            ->with('success', 'Company added successfully.');
    }

    public function edit($id)
    {
        $company      = HrCompany::findOrFail($id);
        $defaultTerms = HrCompany::builtInTerms();
        return view('admin.hr-company.form', compact('company', 'defaultTerms'));
    }

    public function update(Request $request, $id)
    {
        $company = HrCompany::findOrFail($id);

        $data = $this->validated($request, $company);
        $data = $this->handleUploads($request, $data, $company);

        if ($data['is_default']) {
            HrCompany::where('id', '!=', $id)->update(['is_default' => false]);
        }

        $company->update($data);

        return redirect()->route('admin.hr-company.index')
            ->with('success', 'Company updated successfully.');
    }

    public function destroy($id)
    {
        $company = HrCompany::withCount('documents')->findOrFail($id);

        if ($company->documents_count > 0) {
            return back()->with('error', 'This company has ' . $company->documents_count . ' HR document(s). Delete them first or mark the company inactive.');
        }

        foreach (self::FILES as $column) {
            $this->deleteFile($company->$column);
        }
        $company->delete();

        return back()->with('success', 'Company deleted.');
    }

    // ── Helpers ──────────────────────────────────────────────────────

    private function validated(Request $request, ?HrCompany $company = null): array
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'short_name'            => 'nullable|string|max:100',
            'signatory_name'        => 'nullable|string|max:255',
            'signatory_designation' => 'nullable|string|max:255',
            'registered_address'    => 'nullable|string|max:1000',
            'office_address'        => 'nullable|string|max:1000',
            'city'                  => 'nullable|string|max:100',
            'cin'                   => 'nullable|string|max:100',
            'gst'                   => 'nullable|string|max:100',
            'website'               => 'nullable|string|max:255',
            'email'                 => 'nullable|email|max:255',
            'phone'                 => 'nullable|string|max:50',
            'footer_note'           => 'nullable|string|max:1000',
            'brand_color'           => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'letterhead_layout'     => ['nullable', \Illuminate\Validation\Rule::in(array_keys(HrCompany::LAYOUTS))],
            'header_fields'         => 'sometimes|array',
            'header_fields.*'       => ['string', \Illuminate\Validation\Rule::in(array_keys(HrCompany::HEADER_FIELDS))],
            'footer_layout'         => ['nullable', \Illuminate\Validation\Rule::in(array_keys(HrCompany::FOOTER_LAYOUTS))],
            'footer_fields'         => 'sometimes|array',
            'footer_fields.*'       => ['string', \Illuminate\Validation\Rule::in(array_keys(HrCompany::FOOTER_FIELDS))],
            'default_terms'         => 'nullable|string',
            'logo'                  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'signature'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
            'stamp'                 => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
        ]);

        $data['brand_color'] = $data['brand_color'] ?? '#1f3c88';
        $data['letterhead_layout'] = $data['letterhead_layout'] ?? 'classic';
        $data['header_fields'] = $request->has('header_fields_present')
            ? array_values($data['header_fields'] ?? [])
            : ($data['header_fields'] ?? $company->header_fields ?? HrCompany::DEFAULT_HEADER_FIELDS);
        $data['footer_layout'] = $data['footer_layout'] ?? 'logo_left';
        $data['footer_fields'] = $request->has('footer_fields_present')
            ? array_values($data['footer_fields'] ?? [])
            : ($data['footer_fields'] ?? $company->footer_fields ?? HrCompany::DEFAULT_FOOTER_FIELDS);
        $data['is_default']  = $request->boolean('is_default');
        $data['status']      = $request->boolean('status');

        // Admin can reset back to the built-in template
        if ($request->boolean('reset_terms')) {
            $data['default_terms'] = null;
        }

        return $data;
    }

    private function handleUploads(Request $request, array $data, ?HrCompany $company = null): array
    {
        $dir = public_path(HrCompany::UPLOAD_DIR);
        if (!file_exists($dir)) mkdir($dir, 0755, true);

        foreach (self::FILES as $input => $column) {
            unset($data[$input]);

            if ($request->boolean('remove_' . $input) && $company) {
                $this->deleteFile($company->$column);
                $data[$column] = null;
            }

            if ($request->hasFile($input)) {
                if ($company) $this->deleteFile($company->$column);
                $name = $input . '-' . uniqid() . '.' . $request->file($input)->extension();
                $request->file($input)->move($dir, $name);
                $data[$column] = $name;
            }
        }

        return $data;
    }

    private function deleteFile(?string $file): void
    {
        $path = public_path(HrCompany::UPLOAD_DIR . '/' . $file);
        if ($file && file_exists($path)) unlink($path);
    }
}
