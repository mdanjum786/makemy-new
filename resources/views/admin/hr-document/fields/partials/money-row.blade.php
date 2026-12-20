<div class="hr-row d-flex mb-1" style="gap:8px;">
    <input type="text" name="data[{{ $group }}][{{ $i }}][label]" @if($list) list="{{ $list }}" @endif class="form-control form-control-sm"
           value="{{ $row['label'] ?? '' }}" placeholder="Label (select or type)">
    <input type="number" step="1" name="data[{{ $group }}][{{ $i }}][amount]" class="form-control form-control-sm hr-amount hr-calc text-right"
           style="max-width:160px;" value="{{ $row['amount'] ?? '' }}" placeholder="Amount">
    <button type="button" class="btn btn-sm btn-light hr-copy-row" title="Copy row"><i class="fas fa-copy"></i></button>
    <button type="button" class="btn btn-sm btn-light hr-remove-row" title="Remove"><i class="fas fa-trash text-danger"></i></button>
</div>
