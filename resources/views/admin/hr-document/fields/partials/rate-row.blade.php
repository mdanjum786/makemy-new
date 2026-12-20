<div class="hr-row d-flex align-items-center mb-1" style="gap:8px;">
    <input type="text" name="data[earnings][{{ $i }}][label]" list="dl-earning_labels" class="form-control form-control-sm hr-slip"
           value="{{ $row['label'] ?? '' }}" placeholder="Component">
    <input type="number" step="1" min="0" name="data[earnings][{{ $i }}][amount]" class="form-control form-control-sm hr-amount hr-slip text-right"
           style="max-width:130px;" value="{{ $row['amount'] ?? '' }}" placeholder="Monthly rate">
    <input type="hidden" name="data[earnings][{{ $i }}][prorate]" value="0">
    <label class="mb-0 small text-nowrap" title="Reduce by LOP / paid days">
        <input type="checkbox" class="hr-slip" name="data[earnings][{{ $i }}][prorate]" value="1" {{ ($row['prorate'] ?? '1') === '1' ? 'checked' : '' }}> Pro-rate
    </label>
    <input type="hidden" name="data[earnings][{{ $i }}][pf]" value="0">
    <label class="mb-0 small text-nowrap" title="Counts as PF wages">
        <input type="checkbox" class="hr-slip" name="data[earnings][{{ $i }}][pf]" value="1" {{ ($row['pf'] ?? '0') === '1' ? 'checked' : '' }}> PF
    </label>
    <button type="button" class="btn btn-sm btn-light hr-copy-row" title="Copy row"><i class="fas fa-copy"></i></button>
    <button type="button" class="btn btn-sm btn-light hr-remove-row" title="Remove"><i class="fas fa-trash text-danger"></i></button>
</div>
