@php
    $earnings  = old('data.earnings', data_get($document->data, 'earnings', []));
    $extras    = old('data.extra_earnings', data_get($document->data, 'extra_earnings', []));
    $deduction = old('data.other_deductions', data_get($document->data, 'other_deductions', []));
@endphp

<div class="row">
    <div class="col-lg-7">
        <div class="card card-outline card-warning">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Pay Period &amp; Days</h3>
                <a href="{{ route('admin.hr-payroll.settings', ['company' => $document->hr_company_id]) }}" target="_blank" class="ml-auto small"><i class="fas fa-cog"></i> Payroll settings</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Salary Month</label>
                        <input type="month" name="data[month]" id="s_month" class="form-control hr-slip" value="{{ $d('month') }}" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Days in Month <small class="text-muted">(blank = auto)</small></label>
                        <input type="number" step="0.5" min="1" max="31" name="data[total_days]" id="s_total_days" class="form-control hr-slip" value="{{ $d('total_days') }}">
                        <small class="text-muted" id="s_days_hint"></small>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>LOP Days <small class="text-muted">(unpaid leave)</small></label>
                        <input type="number" step="0.5" min="0" max="31" name="data[lop_days]" id="s_lop" class="form-control hr-slip" value="{{ $d('lop_days', '0') }}">
                        <small class="text-muted">Paid days: <strong id="s_paid_days">–</strong></small>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Pay Date</label>
                        <input type="date" name="data[pay_date]" class="form-control" value="{{ $d('pay_date') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Payment Mode</label>
                        <select name="data[payment_mode]" class="form-control">
                            @foreach(['Bank Transfer', 'Cheque', 'Cash', 'UPI'] as $mode)
                                <option {{ $d('payment_mode') === $mode ? 'selected' : '' }}>{{ $mode }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Work Location</label>
                        <input type="text" name="data[location]" list="dl-location" class="form-control" value="{{ $d('location') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Date of Joining</label>
                        <input type="date" name="data[joining_date]" id="f_joining_date" class="form-control" value="{{ $d('joining_date') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header"><h3 class="card-title">Statutory &amp; Bank Details</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 form-group"><label>PAN</label><input type="text" name="data[pan_no]" id="f_pan_no" class="form-control text-uppercase" value="{{ $d('pan_no') }}"></div>
                    <div class="col-md-4 form-group"><label>UAN (PF)</label><input type="text" name="data[uan_no]" id="f_uan_no" class="form-control" value="{{ $d('uan_no') }}"></div>
                    <div class="col-md-4 form-group"><label>ESIC No.</label><input type="text" name="data[esic_no]" id="f_esic_no" class="form-control" value="{{ $d('esic_no') }}"></div>
                    <div class="col-md-4 form-group"><label>Bank Name</label><input type="text" name="data[bank_name]" id="f_bank_name" list="dl-bank_name" class="form-control" value="{{ $d('bank_name') }}"></div>
                    <div class="col-md-4 form-group"><label>Account No.</label><input type="text" name="data[bank_account_no]" id="f_bank_account_no" class="form-control" value="{{ $d('bank_account_no') }}"></div>
                    <div class="col-md-4 form-group"><label>IFSC</label><input type="text" name="data[ifsc_code]" id="f_ifsc_code" class="form-control text-uppercase" value="{{ $d('ifsc_code') }}"></div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title">Salary (full-month rates)</h3></div>
            <div class="card-body">
                <div class="form-row align-items-end p-2 mb-3 rounded" style="background:#eef5ff;">
                    <div class="col-md-4">
                        <label class="small mb-0">Enter total</label>
                        <input type="number" min="0" step="1" id="split_amount" class="form-control form-control-sm" value="{{ $d('split_amount') }}" name="data[split_amount]" placeholder="e.g. 30000">
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-0">Total is</label>
                        <select id="split_mode" name="data[split_mode]" class="form-control form-control-sm">
                            <option value="gross" {{ $d('split_mode') === 'gross' ? 'selected' : '' }}>Monthly Gross</option>
                            <option value="ctc" {{ $d('split_mode') === 'ctc' ? 'selected' : '' }}>Monthly CTC</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-sm btn-primary btn-block" id="splitBtn"><i class="fas fa-magic"></i> Auto-split components</button>
                    </div>
                    <small class="col-12 text-muted mt-1">Splits using this company's Payroll Settings. You can still edit every row afterwards.</small>
                </div>

                <label class="d-flex align-items-center">Earnings
                    <button type="button" class="btn btn-sm btn-link ml-auto" onclick="hrAddRow('tpl-rate', '#earnings'); hrSlipRefresh();"><i class="fas fa-plus"></i> Add component</button>
                </label>
                <div id="earnings">
                    @foreach($earnings as $i => $row)
                        @include('admin.hr-document.fields.partials.rate-row', ['i' => $i, 'row' => $row])
                    @endforeach
                </div>

                <label class="d-flex align-items-center mt-3">Extra earnings this month <small class="text-muted ml-2">(not pro-rated: incentive, overtime, arrears)</small>
                    <button type="button" class="btn btn-sm btn-link ml-auto" onclick="hrAddRow('tpl-extra', '#extras')"><i class="fas fa-plus"></i> Add</button>
                </label>
                <div id="extras">
                    @foreach($extras as $i => $row)
                        @include('admin.hr-document.fields.partials.money-row', ['group' => 'extra_earnings', 'i' => $i, 'row' => $row, 'list' => 'dl-extra_earning_labels'])
                    @endforeach
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label>PF</label>
                        <select name="data[pf_applicable]" class="form-control hr-slip">
                            <option value="1" {{ $d('pf_applicable') === '1' ? 'selected' : '' }}>Deduct PF</option>
                            <option value="0" {{ $d('pf_applicable') === '0' ? 'selected' : '' }}>No PF</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>ESIC</label>
                        <select name="data[esic_applicable]" class="form-control hr-slip">
                            <option value="" {{ $d('esic_applicable') === '' ? 'selected' : '' }}>Auto (gross limit)</option>
                            <option value="1" {{ $d('esic_applicable') === '1' ? 'selected' : '' }}>Deduct ESIC</option>
                            <option value="0" {{ $d('esic_applicable') === '0' ? 'selected' : '' }}>No ESIC</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>PT override <small class="text-muted">(blank = slab)</small></label>
                        <input type="number" step="1" min="0" name="data[pt_override]" class="form-control hr-slip" value="{{ $d('pt_override') }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label>TDS</label>
                        <input type="number" step="1" min="0" name="data[tds]" class="form-control hr-slip" value="{{ $d('tds') }}">
                    </div>
                </div>

                <label class="d-flex align-items-center">Other deductions
                    <button type="button" class="btn btn-sm btn-link ml-auto" onclick="hrAddRow('tpl-deduction', '#deductions')"><i class="fas fa-plus"></i> Add</button>
                </label>
                <div id="deductions">
                    @foreach($deduction as $i => $row)
                        @include('admin.hr-document.fields.partials.money-row', ['group' => 'other_deductions', 'i' => $i, 'row' => $row, 'list' => 'dl-deduction_labels'])
                    @endforeach
                </div>

                <div class="d-flex flex-wrap mt-3" style="gap:24px;">
                    @foreach(['show_rate' => 'Show full-month rate column', 'show_employer' => 'Show employer PF/ESIC', 'computer_generated' => '"Computer generated" note'] as $flag => $label)
                        <div class="form-check">
                            <input type="hidden" name="data[{{ $flag }}]" value="0">
                            <input type="checkbox" class="form-check-input" name="data[{{ $flag }}]" value="1" id="{{ $flag }}" {{ $checked($flag) }}>
                            <label class="form-check-label" for="{{ $flag }}">{{ $label }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-outline card-success" style="position:sticky;top:10px;">
            <div class="card-header"><h3 class="card-title">Payslip Preview</h3> <span class="float-right small text-muted" id="slipStatus"></span></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0" id="slipTable">
                    <thead class="thead-light"><tr><th>Earnings</th><th class="text-right">Rate</th><th class="text-right">Earned</th></tr></thead>
                    <tbody id="slipEarnings"></tbody>
                    <tbody>
                        <tr class="table-secondary font-weight-bold"><td>Gross</td><td class="text-right" id="slipGrossRate"></td><td class="text-right" id="slipGross"></td></tr>
                    </tbody>
                    <thead class="thead-light"><tr><th colspan="2">Deductions</th><th class="text-right">Amount</th></tr></thead>
                    <tbody id="slipDeductions"></tbody>
                    <tbody>
                        <tr class="table-secondary font-weight-bold"><td colspan="2">Total Deductions</td><td class="text-right" id="slipDed"></td></tr>
                        <tr class="table-success font-weight-bold" style="font-size:1.1em;"><td colspan="2">Net Pay</td><td class="text-right" id="slipNet"></td></tr>
                        <tr><td colspan="3" class="small" id="slipWords"></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<template id="tpl-rate">
    @include('admin.hr-document.fields.partials.rate-row', ['i' => '__KEY__', 'row' => ['prorate' => '1', 'pf' => '0']])
</template>
<template id="tpl-extra">
    @include('admin.hr-document.fields.partials.money-row', ['group' => 'extra_earnings', 'i' => '__KEY__', 'row' => [], 'list' => 'dl-extra_earning_labels'])
</template>
<template id="tpl-deduction">
    @include('admin.hr-document.fields.partials.money-row', ['group' => 'other_deductions', 'i' => '__KEY__', 'row' => [], 'list' => 'dl-deduction_labels'])
</template>

@push('scripts')
<script>
let hrSlipTimer = null;

// Recalculate on the server (same code that prints the slip), debounced
function hrSlipRefresh() {
    clearTimeout(hrSlipTimer);
    hrSlipTimer = setTimeout(function () {
        $('#slipStatus').text('calculating…');
        const payload = {};
        $('#hrDocForm').serializeArray().forEach(f => { if (f.name !== '_method') payload[f.name] = f.value; });
        hrPayroll(@json(route('admin.hr-payroll.slip-preview')), payload).done(function (s) {
            $('#s_days_hint').text(s.auto_days + ' days · ' + s.days_basis);
            $('#s_total_days').attr('placeholder', s.auto_days);
            $('#s_paid_days').text(s.paid_days + ' / ' + s.total_days);

            $('#slipEarnings').html(s.earnings.map(e =>
                '<tr><td>' + $('<div>').text(e.label).html() + (e.extra ? ' <small class="text-muted">(extra)</small>' : '') + '</td>' +
                '<td class="text-right text-muted">' + (e.extra ? '' : hrMoney(e.rate)) + '</td><td class="text-right">' + hrMoney(e.earned) + '</td></tr>').join(''));
            $('#slipDeductions').html(s.deductions.map(d =>
                '<tr><td colspan="2">' + $('<div>').text(d.label).html() + '</td><td class="text-right">' + hrMoney(d.amount) + '</td></tr>').join(''));
            $('#slipGrossRate').text(hrMoney(s.gross_rate));
            $('#slipGross').text(hrMoney(s.gross_earned));
            $('#slipDed').text(hrMoney(s.total_deductions));
            $('#slipNet').text(hrMoney(s.net_pay));
            $('#slipWords').text(s.net_words);
            $('#slipStatus').text('');
        }).fail(() => $('#slipStatus').text('could not calculate'));
    }, 300);
}

$(function () {
    $(document).on('input change', '.hr-slip, .hr-calc', hrSlipRefresh);
    $(document).on('hr:recalc hr:company-changed', hrSlipRefresh);
    hrSlipRefresh();

    $('#splitBtn').on('click', function () {
        const amount = parseFloat($('#split_amount').val()) || 0;
        if (!$('#hr_company_id').val()) return Swal.fire('Select a company first');
        if (!amount) return Swal.fire('Enter the monthly total to split');

        hrPayroll(@json(route('admin.hr-payroll.split')), { amount: amount, mode: $('#split_mode').val() }).done(function (r) {
            $('#earnings').empty();
            r.earnings.forEach(function (e) {
                hrAddRow('tpl-rate', '#earnings');
                const row = $('#earnings .hr-row').last();
                row.find('input[name$="[label]"]').val(e.label);
                row.find('input[name$="[amount]"]').val(e.amount);
                row.find('input[type=checkbox][name$="[prorate]"]').prop('checked', e.prorate === '1');
                row.find('input[type=checkbox][name$="[pf]"]').prop('checked', e.pf === '1');
            });
            hrSlipRefresh();
        });
    });
});
</script>
@endpush
