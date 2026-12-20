@php
    $earnings  = old('data.earnings', data_get($document->data, 'earnings', []));
    $deduction = old('data.other_deductions', data_get($document->data, 'other_deductions', []));
    $yesNo = ['1' => 'Applicable', '0' => 'Not Applicable'];
@endphp

<div class="row">
    <div class="col-lg-7">
        <div class="card card-outline card-warning">
            <div class="card-header"><h3 class="card-title">Salary Inputs (monthly, INR)</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Client <small class="text-muted">(optional)</small></label>
                        <input type="text" name="data[client]" list="dl-client" class="form-control" value="{{ $d('client') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Effective From</label>
                        <input type="date" name="data[joining_date]" id="f_joining_date" class="form-control" value="{{ $d('joining_date') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>CTC per Month</label>
                        <input type="number" step="1" min="0" name="data[ctc_month]" id="s_ctc" class="form-control hr-calc" value="{{ $d('ctc_month') }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>PF</label>
                        <select name="data[pf_applicable]" id="s_pf_on" class="form-control hr-calc">
                            @foreach($yesNo as $v => $l)<option value="{{ $v }}" {{ (string) $d('pf_applicable') === (string) $v ? 'selected' : '' }}>PF {{ $l }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>ESIC</label>
                        <select name="data[esic_applicable]" id="s_esic_on" class="form-control hr-calc">
                            @foreach($yesNo as $v => $l)<option value="{{ $v }}" {{ (string) $d('esic_applicable') === (string) $v ? 'selected' : '' }}>ESIC {{ $l }}</option>@endforeach
                        </select>
                    </div>
                </div>

                <div class="form-row align-items-end p-2 mb-3 rounded" style="background:#eef5ff;">
                    <div class="col-md-4">
                        <label class="small mb-0">Enter total (monthly)</label>
                        <input type="number" min="0" step="1" id="split_amount" class="form-control form-control-sm" placeholder="e.g. 30900">
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-0">Total is</label>
                        <select id="split_mode" class="form-control form-control-sm">
                            <option value="ctc">Monthly CTC</option>
                            <option value="gross">Monthly Gross</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-sm btn-primary btn-block" id="splitBtn"><i class="fas fa-magic"></i> Auto-split</button>
                    </div>
                    <small class="col-12 text-muted mt-1">Fills earnings, PF/ESIC and percentages from this company's <a href="{{ route('admin.hr-payroll.settings', ['company' => $document->hr_company_id]) }}" target="_blank">Payroll Settings</a>.</small>
                </div>

                <label class="d-flex align-items-center">Earnings <small class="text-muted ml-2">(first row is the PF / gratuity base, usually Basic)</small>
                    <button type="button" class="btn btn-sm btn-link ml-auto" onclick="hrAddRow('tpl-earning', '#earnings')"><i class="fas fa-plus"></i> Add earning</button>
                </label>
                <div id="earnings">
                    @foreach($earnings as $i => $row)
                        @include('admin.hr-document.fields.partials.money-row', ['group' => 'earnings', 'i' => $i, 'row' => $row, 'list' => 'dl-earning_labels'])
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-outline-info mt-1 mb-3" id="balanceBtn" title="Sets the last earning so that Gross + employer contributions = CTC">
                    <i class="fas fa-balance-scale"></i> Balance last earning from CTC
                </button>

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Professional Tax</label>
                        <input type="number" step="1" min="0" name="data[professional_tax]" class="form-control hr-calc" id="s_pt" value="{{ $d('professional_tax') }}">
                    </div>
                    <div class="col-md-8 form-group">
                        <label>PT note</label>
                        <input type="text" name="data[pt_note]" class="form-control" value="{{ $d('pt_note') }}">
                    </div>
                </div>

                <label class="d-flex align-items-center">Other deductions
                    <button type="button" class="btn btn-sm btn-link ml-auto" onclick="hrAddRow('tpl-deduction', '#deductions')"><i class="fas fa-plus"></i> Add deduction</button>
                </label>
                <div id="deductions">
                    @foreach($deduction as $i => $row)
                        @include('admin.hr-document.fields.partials.money-row', ['group' => 'other_deductions', 'i' => $i, 'row' => $row, 'list' => ''])
                    @endforeach
                </div>

                <details class="mt-3">
                    <summary class="text-primary" style="cursor:pointer;">Statutory percentages</summary>
                    <div class="row mt-2">
                        @foreach(['pf_employee_pct' => 'PF employee %', 'esic_employee_pct' => 'ESIC employee %', 'pf_employer_pct' => 'PF employer %', 'esic_employer_pct' => 'ESIC employer %', 'gratuity_pct' => 'Gratuity % (of base)'] as $key => $label)
                            <div class="col-md-4 form-group">
                                <label class="small">{{ $label }}</label>
                                <input type="number" step="0.01" min="0" name="data[{{ $key }}]" id="s_{{ $key }}" class="form-control form-control-sm hr-calc" value="{{ $d($key) }}">
                            </div>
                        @endforeach
                    </div>
                </details>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-outline card-success" style="position:sticky;top:10px;">
            <div class="card-header"><h3 class="card-title">Live Calculation</h3></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0" id="calcTable">
                    <tr><td>Gross</td><td class="text-right font-weight-bold" data-k="gross"></td></tr>
                    <tr><td>PF (employee)</td><td class="text-right" data-k="pfEmp"></td></tr>
                    <tr><td>ESIC (employee)</td><td class="text-right" data-k="esicEmp"></td></tr>
                    <tr><td>Professional Tax</td><td class="text-right" data-k="pt"></td></tr>
                    <tr><td>Other deductions</td><td class="text-right" data-k="other"></td></tr>
                    <tr class="table-secondary"><td>Total Deductions</td><td class="text-right font-weight-bold" data-k="ded"></td></tr>
                    <tr class="table-danger"><td>Take Home (excl. TDS)</td><td class="text-right font-weight-bold" data-k="takeHome"></td></tr>
                    <tr><td>PF (employer)</td><td class="text-right" data-k="pfEr"></td></tr>
                    <tr><td>ESIC (employer)</td><td class="text-right" data-k="esicEr"></td></tr>
                    <tr><td>Gratuity</td><td class="text-right" data-k="grat"></td></tr>
                    <tr class="table-success"><td>Employer Share Total</td><td class="text-right font-weight-bold" data-k="er"></td></tr>
                    <tr><td>CTC Calculated</td><td class="text-right font-weight-bold" data-k="ctcCalc"></td></tr>
                    <tr><td>Difference vs CTC</td><td class="text-right" data-k="diff"></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<template id="tpl-earning">
    @include('admin.hr-document.fields.partials.money-row', ['group' => 'earnings', 'i' => '__KEY__', 'row' => [], 'list' => 'dl-earning_labels'])
</template>
<template id="tpl-deduction">
    @include('admin.hr-document.fields.partials.money-row', ['group' => 'other_deductions', 'i' => '__KEY__', 'row' => [], 'list' => ''])
</template>

@push('scripts')
<script>
// Mirrors HrDocument::salaryBreakup() so the preview matches the printout
function hrSalaryCalc() {
    const num = sel => parseFloat($(sel).val()) || 0;
    const amounts = $('#earnings .hr-amount').map(function () { return parseFloat($(this).val()) || 0; }).get();
    const gross = amounts.reduce((a, b) => a + b, 0);
    const base = amounts[0] || 0;
    const pfOn = $('#s_pf_on').val() === '1', esicOn = $('#s_esic_on').val() === '1';

    const r = { gross };
    r.pfEmp   = pfOn ? Math.round(base * num('#s_pf_employee_pct') / 100) : 0;
    r.esicEmp = esicOn ? Math.round(gross * num('#s_esic_employee_pct') / 100) : 0;
    r.pt      = num('#s_pt');
    r.other   = $('#deductions .hr-amount').get().reduce((a, el) => a + (parseFloat(el.value) || 0), 0);
    r.ded     = r.pfEmp + r.esicEmp + r.pt + r.other;
    r.takeHome = gross - r.ded;
    r.pfEr    = pfOn ? Math.round(base * num('#s_pf_employer_pct') / 100) : 0;
    r.esicEr  = esicOn ? Math.round(gross * num('#s_esic_employer_pct') / 100) : 0;
    r.grat    = Math.round(base * num('#s_gratuity_pct') / 100);
    r.er      = r.pfEr + r.esicEr + r.grat;
    r.ctcCalc = gross + r.er;
    r.diff    = (num('#s_ctc') || r.ctcCalc) - r.ctcCalc;

    Object.entries(r).forEach(([k, v]) => $('#calcTable [data-k="' + k + '"]').text(hrMoney(v)));
    $('#calcTable [data-k="diff"]').toggleClass('text-danger', Math.abs(r.diff) >= 1);
}

$(function () {
    $(document).on('hr:recalc', hrSalaryCalc);
    hrSalaryCalc();

    $('#split_amount').val($('#s_ctc').val());
    $('#splitBtn').on('click', function () {
        const amount = parseFloat($('#split_amount').val()) || 0;
        if (!$('#hr_company_id').val()) return Swal.fire('Select a company first');
        if (!amount) return Swal.fire('Enter the monthly total to split');

        hrPayroll(@json(route('admin.hr-payroll.split')), { amount: amount, mode: $('#split_mode').val() }).done(function (r) {
            $('#earnings').empty();
            r.earnings.forEach(function (e) {
                hrAddRow('tpl-earning', '#earnings');
                const row = $('#earnings .hr-row').last();
                row.find('input[name$="[label]"]').val(e.label);
                row.find('input[name$="[amount]"]').val(e.amount);
            });
            $('#s_ctc').val(r.ctc);
            $('#s_pf_on').val(r.pf_on ? '1' : '0');
            $('#s_esic_on').val(r.esic_on ? '1' : '0');
            Object.entries(r.settings).forEach(([k, v]) => $('#s_' + k).val(v));
            $('#s_pt').val(r.professional_tax);
            hrSalaryCalc();
        });
    });

    // Solve the last earning so Gross + PF(er) + Gratuity + ESIC(er) = CTC
    $('#balanceBtn').on('click', function () {
        const ctc = parseFloat($('#s_ctc').val()) || 0;
        const inputs = $('#earnings .hr-amount');
        if (!ctc || inputs.length < 2) return Swal.fire('Enter CTC per month and at least two earnings (e.g. Basic + HRA).');

        const pct = id => (parseFloat($(id).val()) || 0) / 100;
        const base = parseFloat(inputs.first().val()) || 0;
        const pfEr = $('#s_pf_on').val() === '1' ? pct('#s_pf_employer_pct') : 0;
        const esicEr = $('#s_esic_on').val() === '1' ? pct('#s_esic_employer_pct') : 0;
        const others = inputs.slice(0, -1).get().reduce((a, el) => a + (parseFloat(el.value) || 0), 0);

        const gross = Math.floor((ctc - Math.round(base * pfEr) - Math.round(base * pct('#s_gratuity_pct'))) / (1 + esicEr));
        inputs.last().val(Math.max(0, gross - others));
        hrSalaryCalc();
    });
});
</script>
@endpush
