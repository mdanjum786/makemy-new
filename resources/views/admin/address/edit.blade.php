@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h4>Edit Address</h4>

    <form method="POST" action="{{ route('admin.address.update', $address->id) }}">
        @csrf
        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" required>{{ old('address', $address->address) }}</textarea>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $address->phone) }}">
        </div>
        <div class="mb-3">
            <label>WhatsApp No</label>
            <input type="text" name="whatsapp_no" class="form-control" value="{{ old('whatsapp_no', $address->whatsapp_no) }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $address->email) }}">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="status" class="form-check-input" id="status" {{ old('status', $address->status) ? 'checked' : '' }}>
            <label class="form-check-label" for="status">Active</label>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
