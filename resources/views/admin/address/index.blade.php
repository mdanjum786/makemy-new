@extends('admin.layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Addresses</h4>
        <a href="{{ route('admin.address.create') }}" class="btn btn-primary">Add Address</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Address</th>
                <th>Phone</th>
                <th>WhatsApp</th>
                <th>Email</th>
                <th>Status</th>
                <th>Default</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($addresses as $addr)
            <tr>
                <td>{{ $addr->id }}</td>
                <td>{{ $addr->address }}</td>
                <td>{{ $addr->phone }}</td>
                <td>{{ $addr->whatsapp_no }}</td>
                <td>{{ $addr->email }}</td>
                <td>{{ $addr->status ? 'Active' : 'Inactive' }}</td>
                <td>{{ $addr->is_default ? 'Yes' : 'No' }}</td>
                <td>
                    <a href="{{ route('admin.address.edit', $addr->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('admin.address.delete', $addr->id) }}" method="POST" style="display:inline-block">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                    @if(!$addr->is_default)
                    <form action="{{ route('admin.address.set-default', $addr->id) }}" method="POST" style="display:inline-block">@csrf<button class="btn btn-sm btn-success">Set Default</button></form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
