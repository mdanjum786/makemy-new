@extends('admin.layouts.master-layouts')
@section('title', 'Payroll Settings')
@php
    $old = fn ($key, $default = null) => old('settings.' . $key, data_get($settings, $key, $default));
    $on  = fn ($key) => (string) $old($key) === '1' ? 'checked' : '';
    $components = old('settings.components', $settings['components']);
    $slabs      = old('settings.pt.slabs', $settings['pt']['slabs']);
    $weekDays   = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
@endphp
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
    <h4 class="mb-0"><i class="fas fa-sliders-h"></i> Payroll Settings</h4>
    @if($companies->isNotEmpty())
        <form method="GET" class="form-inline">
            <label class="mr-2">Company</label>
            <select name="company" class="form-control form-control-sm" onchange="this.form.submit()">
                @foreach($companies as $c)
                    <option value="{{ $c->id }}" {{ optional($company)->id === $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </form>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
@endif
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

@if(!$company)
    <div class="alert alert-warning">Add an <a href="{{ route('admin.hr-company.create') }}">HR company</a> first — payroll settings are kept per company.</div>
@else
<form method="POST" id="payrollForm" action="{{ route('admin.hr-payroll.update', $company->id) }}">
    @csrf @method('PUT')

    <div class="row">
        <div class="col-lg-8">
            <div class="card card-outline card-primary">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title">Salary Split — how a total is divided into components</h3>
                    <button type="button" class="btn btn-sm btn-outline-primary ml-auto" onclick="addComponent()"><i class="fas fa-plus"></i> Add component</button>
                </div>
                <div class="card-body p-2">
                    <table class="table table-sm mb-1">
                        <thead><tr><th>Component</th><th style="width:210px;">Calculated as</th><th style="width:110px;">Value</th><th class="text-center" title="Reduced for LOP days">Pro-rate</th><th class="text-center" title="Included in PF wages">PF wage</th><th></th></tr></thead>
                        <tbody id="components">
                            @foreach($components as $i => $c)
                                @include('admin.hr-payroll.component-row', ['i' => $i, 'c' => $c])
                            @endforeach
                        </tbody>
                    </table>
                    <p class="small text-muted mb-0 px-1">
                        The <strong>first row is Basic</strong> (used for "% of Basic", gratuity and bonus).
                        One <strong>Balance</strong> row takes whatever is left so the components always add up to the gross.
                        When CTC is entered, gross is worked out so that gross + employer PF + ESIC + gratuity (+ bonus) = CTC.
                    </p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card card-outline card-info">
                        <div class="card-header"><h3 class="card-title">Provident Fund</h3></div>
                        <div class="card-body">
                            <div class="form-check mb-2">
                                <input type="hidden" name="settings[pf][enabled]" value="0">
                                <input type="checkbox" class="form-check-input pr" name="settings[pf][enabled]" value="1" id="pf_en" {{ $on('pf.enabled') }}>
                                <label class="form-check-label" for="pf_en">PF applicable by default</label>
                            </div>
                            <div class="form-row">
                                <div class="col form-group"><label class="small">Employee %</label><input type="number" step="0.01" name="settings[pf][employee_pct]" class="form-control form-control-sm pr" value="{{ $old('pf.employee_pct') }}"></div>
                                <div class="col form-group"><label class="small">Employer %</label><input type="number" step="0.01" name="settings[pf][employer_pct]" class="form-control form-control-sm pr" value="{{ $old('pf.employer_pct') }}"></div>
                                <div class="col form-group"><label class="small">Wage ceiling</label><input type="number" step="1" name="settings[pf][ceiling]" class="form-control form-control-sm pr" value="{{ $old('pf.ceiling') }}"></div>
                            </div>
                            <div class="form-check">
                                <input type="hidden" name="settings[pf][apply_ceiling]" value="0">
                                <input type="checkbox" class="form-check-input pr" name="settings[pf][apply_ceiling]" value="1" id="pf_ceil" {{ $on('pf.apply_ceiling') }}>
                                <label class="form-check-label small" for="pf_ceil">Calculate PF on wages capped at the ceiling</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-outline card-info">
                        <div class="card-header"><h3 class="card-title">ESIC</h3></div>
                        <div class="card-body">
                            <div class="form-check mb-2">
                                <input type="hidden" name="settings[esic][enabled]" value="0">
                                <input type="checkbox" class="form-check-input pr" name="settings[esic][enabled]" value="1" id="esic_en" {{ $on('esic.enabled') }}>
                                <label class="form-check-label" for="esic_en">Apply ESIC when gross is within the limit</label>
                            </div>
                            <div class="form-row">
                                <div class="col form-group"><label class="small">Employee %</label><input type="number" step="0.01" name="settings[esic][employee_pct]" class="form-control form-control-sm pr" value="{{ $old('esic.employee_pct') }}"></div>
                                <div class="col form-group"><label class="small">Employer %</label><input type="number" step="0.01" name="settings[esic][employer_pct]" class="form-control form-control-sm pr" value="{{ $old('esic.employer_pct') }}"></div>
                                <div class="col form-group"><label class="small">Gross limit</label><input type="number" step="1" name="settings[esic][gross_limit]" class="form-control form-control-sm pr" value="{{ $old('esic.gross_limit') }}"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-outline card-warning">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="card-title">Professional Tax (monthly slabs)</h3>
                            <button type="button" class="btn btn-sm btn-link ml-auto" onclick="addSlab()"><i class="fas fa-plus"></i> Slab</button>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-2">
                                <input type="hidden" name="settings[pt][enabled]" value="0">
                                <input type="checkbox" class="form-check-input pr" name="settings[pt][enabled]" value="1" id="pt_en" {{ $on('pt.enabled') }}>
                                <label class="form-check-label" for="pt_en">Deduct Professional Tax</label>
                            </div>
                            <table class="table table-sm mb-2">
                                <thead><tr><th class="small">Gross up to (blank = above)</th><th class="small">PT amount</th><th></th></tr></thead>
                                <tbody id="slabs">
                                    @foreach($slabs as $i => $slab)
                                        @include('admin.hr-payroll.slab-row', ['i' => $i, 'slab' => $slab])
                                    @endforeach
                                </tbody>
                            </table>
                            <label class="small">Top-slab amount in February <small class="text-muted">(e.g. 300 in Maharashtra; blank = same)</small></label>
                            <input type="number" step="1" name="settings[pt][february_amount]" class="form-control form-control-sm pr" value="{{ $old('pt.february_amount') }}">
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-outline card-warning">
                        <div class="card-header"><h3 class="card-title">Gratuity, Bonus &amp; Days</h3></div>
                        <div class="card-body">
                            <div class="form-row align-items-end">
                                <div class="col form-group">
                                    <div class="form-check">
                                        <input type="hidden" name="settings[gratuity][enabled]" value="0">
                                        <input type="checkbox" class="form-check-input pr" name="settings[gratuity][enabled]" value="1" id="gr_en" {{ $on('gratuity.enabled') }}>
                                        <label class="form-check-label small" for="gr_en">Gratuity in CTC (% of Basic)</label>
                                    </div>
                                    <input type="number" step="0.01" name="settings[gratuity][pct]" class="form-control form-control-sm pr" value="{{ $old('gratuity.pct') }}">
                                </div>
                                <div class="col form-group">
                                    <div class="form-check">
                                        <input type="hidden" name="settings[bonus][enabled]" value="0">
                                        <input type="checkbox" class="form-check-input pr" name="settings[bonus][enabled]" value="1" id="bo_en" {{ $on('bonus.enabled') }}>
                                        <label class="form-check-label small" for="bo_en">Statutory bonus in CTC (% of Basic)</label>
                                    </div>
                                    <input type="number" step="0.01" name="settings[bonus][pct]" class="form-control form-control-sm pr" value="{{ $old('bonus.pct') }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="small">Salary days basis (for pro-rating)</label>
                                <select name="settings[days_basis]" class="form-control form-control-sm pr" id="days_basis">
                                    @foreach(\App\Services\PayrollCalculator::DAYS_BASIS as $key => $label)
                                        <option value="{{ $key }}" {{ $old('days_basis') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="weeklyOffs">
                                <label class="small d-block">Weekly offs (for "Working days")</label>
                                @foreach($weekDays as $n => $day)
                                    <label class="small mr-2 mb-0"><input type="checkbox" name="settings[weekly_offs][]" value="{{ $n }}" {{ in_array((string) $n, array_map('strval', (array) $old('weekly_offs', [])), true) ? 'checked' : '' }}> {{ substr($day, 0, 3) }}</label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-outline card-success" style="position:sticky;top:10px;">
                <div class="card-header"><h3 class="card-title">Try it</h3></div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="col-7"><input type="number" id="testAmount" class="form-control form-control-sm" value="30000" min="0"></div>
                        <div class="col-5">
                            <select id="testMode" class="form-control form-control-sm">
                                <option value="gross">Gross</option>
                                <option value="ctc">CTC</option>
                            </select>
                        </div>
                    </div>
                    <table class="table table-sm mt-2 mb-0" id="testResult"></table>
                    <small class="text-muted">Preview uses the values on this page, before saving.</small>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Settings</button>
                    <button type="submit" name="reset" value="1" class="btn btn-link text-danger float-right" onclick="return confirm('Reset this company to the default payroll settings?')">Reset defaults</button>
                </div>
            </div>
        </div>
    </div>
</form>

<template id="tpl-component">
    @include('admin.hr-payroll.component-row', ['i' => '__KEY__', 'c' => ['label' => '', 'type' => 'fixed', 'value' => '', 'prorate' => '1', 'pf' => '0']])
</template>
<template id="tpl-slab">
    @include('admin.hr-payroll.slab-row', ['i' => '__KEY__', 'slab' => ['upto' => '', 'amount' => '']])
</template>
@endif
@endsection

@push('scripts')
<script>
let rowSeq = Date.now();
function addRowFrom(tpl, target) {
    $(target).append(document.getElementById(tpl).innerHTML.replace(/__KEY__/g, ++rowSeq));
    preview();
}
function addComponent() { addRowFrom('tpl-component', '#components'); }
function addSlab() { addRowFrom('tpl-slab', '#slabs'); }

let previewTimer;
function preview() {
    clearTimeout(previewTimer);
    previewTimer = setTimeout(function () {
        const payload = { _token: @json(csrf_token()), amount: $('#testAmount').val() || 0, mode: $('#testMode').val() };
        $('#payrollForm').serializeArray().forEach(f => {
            if (f.name === '_method' || f.name === '_token') return;
            // weekly_offs[] repeats — collect as array
            if (f.name.endsWith('[]')) { (payload[f.name] = payload[f.name] || []).push(f.value); }
            else payload[f.name] = f.value;
        });
        $.post(@json(route('admin.hr-payroll.split')), payload).done(function (r) {
            const fmt = n => Math.round(n).toLocaleString('en-US');
            const esc = t => $('<div>').text(t).html();
            let html = r.earnings.map(e => '<tr><td>' + esc(e.label) + '</td><td class="text-right">' + fmt(e.amount) + '</td></tr>').join('');
            html += '<tr class="table-secondary font-weight-bold"><td>Gross</td><td class="text-right">' + fmt(r.gross) + '</td></tr>';
            html += '<tr><td>Employer PF</td><td class="text-right">' + fmt(r.employer.pf) + '</td></tr>';
            html += '<tr><td>Employer ESIC ' + (r.esic_on ? '' : '<small class="text-muted">(n/a)</small>') + '</td><td class="text-right">' + fmt(r.employer.esic) + '</td></tr>';
            html += '<tr><td>Gratuity</td><td class="text-right">' + fmt(r.employer.gratuity) + '</td></tr>';
            if (r.employer.bonus) html += '<tr><td>Bonus</td><td class="text-right">' + fmt(r.employer.bonus) + '</td></tr>';
            html += '<tr class="table-success font-weight-bold"><td>CTC / month</td><td class="text-right">' + fmt(r.ctc) + '</td></tr>';
            html += '<tr><td>Professional Tax</td><td class="text-right">' + fmt(r.professional_tax) + '</td></tr>';
            $('#testResult').html(html);
        }).fail(() => $('#testResult').html('<tr><td class="text-danger">Check the values above.</td></tr>'));
    }, 300);
}

$(function () {
    $(document).on('input change', '#payrollForm input, #payrollForm select, #testAmount, #testMode', preview);
    $(document).on('click', '.remove-row', function () { $(this).closest('tr').remove(); preview(); });
    $('#days_basis').on('change', function () { $('#weeklyOffs').toggle(this.value === 'working'); }).trigger('change');
    preview();
});
</script>
@endpush
