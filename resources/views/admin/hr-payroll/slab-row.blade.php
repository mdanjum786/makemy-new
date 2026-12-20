<tr>
    <td><input type="number" step="1" min="0" name="settings[pt][slabs][{{ $i }}][upto]" class="form-control form-control-sm" value="{{ $slab['upto'] ?? '' }}" placeholder="and above"></td>
    <td><input type="number" step="1" min="0" name="settings[pt][slabs][{{ $i }}][amount]" class="form-control form-control-sm" value="{{ $slab['amount'] ?? '' }}"></td>
    <td><button type="button" class="btn btn-sm btn-light remove-row"><i class="fas fa-trash text-danger"></i></button></td>
</tr>
