@extends('admin.layouts.master-layouts')
@section('title', 'Certificate Companies')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="fas fa-building"></i> Certificate Companies</h4>
    <a href="{{ route('admin.certificate-company.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Add Company
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible">{{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
@endif

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Logo</th>
                    <th>Company Name</th>
                    <th>Signatory</th>
                    <th>Signature</th>
                    <th>Default</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>
                        @if($c->logo_path && file_exists(public_path('assets/certificates/'.$c->logo_path)))
                            <img src="{{ asset('assets/certificates/'.$c->logo_path) }}" height="40" style="object-fit:contain;">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td><strong>{{ $c->name }}</strong></td>
                    <td>{{ $c->signatory_name }}<br><small class="text-muted">{{ $c->signatory_designation }}</small></td>
                    <td>
                        @if($c->signature_path && file_exists(public_path('assets/certificates/'.$c->signature_path)))
                            <img src="{{ asset('assets/certificates/'.$c->signature_path) }}" height="36" style="object-fit:contain;">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if($c->is_default)
                            <span class="badge badge-success">Default</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $c->status ? 'success' : 'secondary' }}">
                            {{ $c->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.certificate-company.edit', $c->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.certificate-company.destroy', $c->id) }}"
                              style="display:inline;" onsubmit="return confirm('Delete this company?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">No companies yet. <a href="{{ route('admin.certificate-company.create') }}">Add one</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
