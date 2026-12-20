<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CertificateCompany;
use Illuminate\Http\Request;

class CertificateCompanyController extends Controller
{
    public function index()
    {
        $companies = CertificateCompany::latest()->get();
        return view('admin.certificate-company.index', compact('companies'));
    }

    public function create()
    {
        return view('admin.certificate-company.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                   => 'required|string|max:255',
            'signatory_name'         => 'required|string|max:255',
            'signatory_designation'  => 'nullable|string|max:255',
            'logo'                   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'signature'              => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $dir = public_path('assets/certificates');
        if (!file_exists($dir)) mkdir($dir, 0755, true);

        if ($request->hasFile('logo')) {
            $name = 'company-logo-' . time() . '.' . $request->logo->extension();
            $request->logo->move($dir, $name);
            $data['logo_path'] = $name;
        }

        if ($request->hasFile('signature')) {
            $name = 'company-sig-' . time() . '.' . $request->signature->extension();
            $request->signature->move($dir, $name);
            $data['signature_path'] = $name;
        }

        $data['is_default'] = (bool) $request->input('is_default', 0);
        $data['status']     = (bool) $request->input('status', 0);

        if ($data['is_default']) {
            // Only one default at a time
            CertificateCompany::query()->update(['is_default' => false]);
        }

        unset($data['logo'], $data['signature']);
        CertificateCompany::create($data);

        return redirect()->route('admin.certificate-company.index')
            ->with('success', 'Company added successfully.');
    }

    public function edit($id)
    {
        $company = CertificateCompany::findOrFail($id);
        return view('admin.certificate-company.edit', compact('company'));
    }

    public function update(Request $request, $id)
    {
        $company = CertificateCompany::findOrFail($id);

        $data = $request->validate([
            'name'                   => 'required|string|max:255',
            'signatory_name'         => 'required|string|max:255',
            'signatory_designation'  => 'nullable|string|max:255',
            'logo'                   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'signature'              => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $dir = public_path('assets/certificates');
        if (!file_exists($dir)) mkdir($dir, 0755, true);

        if ($request->hasFile('logo')) {
            if ($company->logo_path && file_exists($dir . '/' . $company->logo_path)) {
                unlink($dir . '/' . $company->logo_path);
            }
            $name = 'company-logo-' . time() . '.' . $request->logo->extension();
            $request->logo->move($dir, $name);
            $data['logo_path'] = $name;
        }

        if ($request->hasFile('signature')) {
            if ($company->signature_path && file_exists($dir . '/' . $company->signature_path)) {
                unlink($dir . '/' . $company->signature_path);
            }
            $name = 'company-sig-' . time() . '.' . $request->signature->extension();
            $request->signature->move($dir, $name);
            $data['signature_path'] = $name;
        }

        $data['is_default'] = (bool) $request->input('is_default', 0);
        $data['status']     = (bool) $request->input('status', 0);

        if ($data['is_default']) {
            CertificateCompany::where('id', '!=', $id)->update(['is_default' => false]);
        }

        unset($data['logo'], $data['signature']);
        $company->update($data);

        return redirect()->route('admin.certificate-company.index')
            ->with('success', 'Company updated successfully.');
    }

    public function destroy($id)
    {
        $company = CertificateCompany::findOrFail($id);
        $dir = public_path('assets/certificates');
        foreach (['logo_path', 'signature_path'] as $field) {
            if ($company->$field && file_exists($dir . '/' . $company->$field)) {
                unlink($dir . '/' . $company->$field);
            }
        }
        $company->delete();
        return back()->with('success', 'Company deleted.');
    }
}
