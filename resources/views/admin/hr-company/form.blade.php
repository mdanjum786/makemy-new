@extends('admin.layouts.master-layouts')
@section('title', isset($company) ? 'Edit HR Company' : 'Add HR Company')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="fas fa-building"></i> {{ isset($company) ? 'Edit' : 'Add' }} HR Company</h4>
    <a href="{{ route('admin.hr-company.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
</div>

@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="POST" enctype="multipart/form-data"
      action="{{ isset($company) ? route('admin.hr-company.update', $company->id) : route('admin.hr-company.store') }}">
    @csrf
    @if(isset($company)) @method('PUT') @endif

    <div class="card card-outline card-primary">
        <div class="card-header"><h3 class="card-title">Company Details</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Legal Company Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required
                           value="{{ old('name', $company->name ?? '') }}" placeholder="e.g. Provana India Private Limited">
                </div>
                <div class="col-md-3 form-group">
                    <label>Short / Brand Name</label>
                    <input type="text" name="short_name" class="form-control"
                           value="{{ old('short_name', $company->short_name ?? '') }}" placeholder="e.g. Provana">
                </div>
                <div class="col-md-3 form-group">
                    <label>City (default "Place")</label>
                    <input type="text" name="city" class="form-control"
                           value="{{ old('city', $company->city ?? '') }}" placeholder="e.g. Noida">
                </div>
                <div class="col-md-6 form-group">
                    <label>Office / Work Address</label>
                    <textarea name="office_address" rows="2" class="form-control" placeholder="A-32, Sector-2, Noida (UP)">{{ old('office_address', $company->office_address ?? '') }}</textarea>
                </div>
                <div class="col-md-6 form-group">
                    <label>Registered Office Address</label>
                    <textarea name="registered_address" rows="2" class="form-control">{{ old('registered_address', $company->registered_address ?? '') }}</textarea>
                </div>
                <div class="col-md-3 form-group">
                    <label>CIN</label>
                    <input type="text" name="cin" class="form-control" value="{{ old('cin', $company->cin ?? '') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>GST No.</label>
                    <input type="text" name="gst" class="form-control" value="{{ old('gst', $company->gst ?? '') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Website</label>
                    <input type="text" name="website" class="form-control" value="{{ old('website', $company->website ?? '') }}" placeholder="www.example.com">
                </div>
                <div class="col-md-3 form-group">
                    <label>Brand Colour</label>
                    <input type="color" name="brand_color" class="form-control" value="{{ old('brand_color', $company->brand_color ?? '#1f3c88') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>HR Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $company->email ?? '') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $company->phone ?? '') }}">
                </div>
                <div class="col-md-6 form-group">
                    <label>Letterhead Layout</label>
                    <select name="letterhead_layout" class="form-control">
                        @foreach(\App\Models\HrCompany::LAYOUTS as $key => $label)
                            <option value="{{ $key }}" {{ old('letterhead_layout', $company->letterhead_layout ?? 'classic') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Used for every HR document of this company.</small>
                </div>
                <div class="col-md-6 form-group">
                    <label>Additional Company Note <small class="text-muted">(optional header line)</small></label>
                    <textarea name="footer_note" rows="2" class="form-control">{{ old('footer_note', $company->footer_note ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    @php
        $selectedHeaderFields = (array) old('header_fields', $company->header_fields ?? \App\Models\HrCompany::DEFAULT_HEADER_FIELDS);
    @endphp
    <div class="card card-outline card-info">
        <div class="card-header"><h3 class="card-title">First-page Header Content</h3></div>
        <div class="card-body">
            <p class="text-muted">Choose the company details to show in the header. The header appears on the first page only.</p>
            <input type="hidden" name="header_fields_present" value="1">
            <div class="row">
                @foreach(\App\Models\HrCompany::HEADER_FIELDS as $field => $label)
                    <div class="col-md-3 form-group mb-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="header_fields[]" value="{{ $field }}"
                                   id="header_field_{{ $field }}" {{ in_array($field, $selectedHeaderFields, true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="header_field_{{ $field }}">{{ $label }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @php
        $selectedFooterFields = (array) old('footer_fields', $company->footer_fields ?? \App\Models\HrCompany::DEFAULT_FOOTER_FIELDS);
    @endphp
    <div class="card card-outline card-info">
        <div class="card-header"><h3 class="card-title">Footer Content &amp; Position</h3></div>
        <div class="card-body">
            <p class="text-muted">Choose what appears in the footer. By default, the logo is on the left and the website is on the right.</p>
            <input type="hidden" name="footer_fields_present" value="1">
            <div class="form-group">
                <label for="footer_layout">Footer position</label>
                <select name="footer_layout" id="footer_layout" class="form-control" style="max-width:360px;">
                    @foreach(\App\Models\HrCompany::FOOTER_LAYOUTS as $key => $label)
                        <option value="{{ $key }}" {{ old('footer_layout', $company->footer_layout ?? 'logo_left') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                @foreach(\App\Models\HrCompany::FOOTER_FIELDS as $field => $label)
                    <div class="col-md-3 form-group mb-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="footer_fields[]" value="{{ $field }}"
                                   id="footer_field_{{ $field }}" {{ in_array($field, $selectedFooterFields, true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="footer_field_{{ $field }}">{{ $label }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card card-outline card-info">
        <div class="card-header"><h3 class="card-title">Branding & Signatory</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Authorised Signatory Name</label>
                    <input type="text" name="signatory_name" class="form-control" value="{{ old('signatory_name', $company->signatory_name ?? '') }}">
                </div>
                <div class="col-md-6 form-group">
                    <label>Signatory Designation</label>
                    <input type="text" name="signatory_designation" class="form-control" value="{{ old('signatory_designation', $company->signatory_designation ?? '') }}" placeholder="e.g. Director - HR">
                </div>
                @foreach(['logo' => ['logo_path', 'Logo (max 2MB)'], 'signature' => ['signature_path', 'Signature (max 1MB)'], 'stamp' => ['stamp_path', 'Company Seal / Stamp (max 1MB)']] as $input => [$column, $label])
                    <div class="col-md-4 form-group">
                        <label>{{ $label }}</label>
                        <input type="file" name="{{ $input }}" class="form-control-file" accept="image/*">
                        @if(isset($company) && ($url = $company->fileUrl($column)))
                            <div class="mt-2 d-flex align-items-center">
                                <img src="{{ $url }}" height="50" style="object-fit:contain;max-width:160px;border:1px solid #eee;padding:4px;border-radius:4px;">
                                <div class="form-check ml-3">
                                    <input type="checkbox" class="form-check-input" name="remove_{{ $input }}" value="1" id="remove_{{ $input }}">
                                    <label class="form-check-label text-danger" for="remove_{{ $input }}">Remove</label>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="d-flex" style="gap:24px;">
                <div class="form-check">
                    <input type="hidden" name="is_default" value="0">
                    <input type="checkbox" class="form-check-input" name="is_default" id="is_default" value="1" {{ old('is_default', $company->is_default ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_default">Default company</label>
                </div>
                <div class="form-check">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" class="form-check-input" name="status" id="status" value="1" {{ old('status', $company->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-secondary">
        <div class="card-header">
            <h3 class="card-title">Employment Agreement Template <small class="text-muted">(used in offer letters)</small></h3>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2">
                Placeholders:
                @foreach(['{employee_name}','{employee_address}','{designation}','{department}','{company_name}','{company_short_name}','{joining_date}','{issue_date}','{place_of_work}','{probation_months}','{probation_notice_days}','{notice_period_days}','{working_hours}','{retirement_age}','{non_compete_months}'] as $ph)
                    <code>{{ $ph }}</code>
                @endforeach
            </p>
            <textarea name="default_terms" id="default_terms" class="form-control">{{ old('default_terms', ($company->default_terms ?? null) ?: $defaultTerms) }}</textarea>
            @if(isset($company) && $company->default_terms)
                <div class="form-check mt-2">
                    <input type="checkbox" class="form-check-input" name="reset_terms" value="1" id="reset_terms">
                    <label class="form-check-label" for="reset_terms">Reset to built-in template</label>
                </div>
            @endif
        </div>
    </div>

    <button type="submit" class="btn btn-success mb-4"><i class="fas fa-save"></i> {{ isset($company) ? 'Update Company' : 'Save Company' }}</button>
</form>
@endsection

@push('scripts')
<script>
$(function () {
    $('#default_terms').summernote({ height: 400 });
});
</script>
@endpush
