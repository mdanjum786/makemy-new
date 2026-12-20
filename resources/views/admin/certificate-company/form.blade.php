@extends('admin.layouts.master-layouts')
@section('title', isset($company) ? 'Edit Company' : 'Add Company')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="fas fa-building"></i> {{ isset($company) ? 'Edit' : 'Add' }} Certificate Company</h4>
    <a href="{{ route('admin.certificate-company.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST"
              action="{{ isset($company) ? route('admin.certificate-company.update', $company->id) : route('admin.certificate-company.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if(isset($company)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Company Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $company->name ?? '') }}" required placeholder="e.g. MakeMyCareers Pvt. Ltd.">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Signatory Name <span class="text-danger">*</span></label>
                    <input type="text" name="signatory_name" class="form-control"
                           value="{{ old('signatory_name', $company->signatory_name ?? '') }}" required placeholder="e.g. Anjum Khan">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Signatory Designation</label>
                    <input type="text" name="signatory_designation" class="form-control"
                           value="{{ old('signatory_designation', $company->signatory_designation ?? '') }}" placeholder="e.g. CEO & Founder">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Company Logo <small class="text-muted">(PNG/JPG, max 2MB)</small></label>
                    <input type="file" name="logo" class="form-control-file" accept="image/*">
                    @if(isset($company) && $company->logo_path && file_exists(public_path('assets/certificates/'.$company->logo_path)))
                        <div class="mt-2">
                            <img src="{{ asset('assets/certificates/'.$company->logo_path) }}" height="50" style="object-fit:contain;border:1px solid #eee;padding:4px;border-radius:4px;">
                            <small class="text-muted ml-2">Current logo</small>
                        </div>
                    @endif
                </div>
                <div class="col-md-6 mb-3">
                    <label>Signatory Signature <small class="text-muted">(PNG/JPG, max 1MB)</small></label>
                    <input type="file" name="signature" class="form-control-file" accept="image/*">
                    @if(isset($company) && $company->signature_path && file_exists(public_path('assets/certificates/'.$company->signature_path)))
                        <div class="mt-2">
                            <img src="{{ asset('assets/certificates/'.$company->signature_path) }}" height="40" style="object-fit:contain;border:1px solid #eee;padding:4px;border-radius:4px;">
                            <small class="text-muted ml-2">Current signature</small>
                        </div>
                    @endif
                </div>
                <div class="col-md-6 mb-3 d-flex align-items-end" style="gap:24px;">
                    <div class="form-check">
                        <input type="hidden" name="is_default" value="0">
                        <input type="checkbox" class="form-check-input" name="is_default" id="is_default"
                               value="1" {{ old('is_default', $company->is_default ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_default">Set as Default</label>
                    </div>
                    <div class="form-check">
                        <input type="hidden" name="status" value="0">
                        <input type="checkbox" class="form-check-input" name="status" id="status"
                               value="1" {{ old('status', $company->status ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> {{ isset($company) ? 'Update Company' : 'Save Company' }}
            </button>
        </form>
    </div>
</div>
@endsection
