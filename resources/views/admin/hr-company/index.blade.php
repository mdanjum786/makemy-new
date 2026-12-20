@extends('admin.layouts.master-layouts')
@section('title', 'HR Companies')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="fas fa-building"></i> HR Companies</h4>
    <a href="{{ route('admin.hr-company.create') }}" class="btn btn-primary btn-sm">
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
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="thead-dark">
                <tr>
                    <th>Logo</th>
                    <th>Company</th>
                    <th>CIN / GST</th>
                    <th>Signatory</th>
                    <th>Documents</th>
                    <th>Status</th>
                    <th style="width:170px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $c)
                <tr>
                    <td>
                        @if($url = $c->fileUrl('logo_path'))
                            <img src="{{ $url }}" height="40" style="object-fit:contain;max-width:120px;">
                        @else
                            <span class="d-inline-block rounded" style="width:28px;height:28px;background:{{ $c->brand_color }};"></span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $c->name }}</strong>
                        @if($c->is_default) <span class="badge badge-success ml-1">Default</span> @endif
                        <br><small class="text-muted">{{ $c->city }} {{ $c->website ? '· '.$c->website : '' }}</small>
                    </td>
                    <td><small>{{ $c->cin ?: '—' }}<br>{{ $c->gst }}</small></td>
                    <td>{{ $c->signatory_name ?: '—' }}<br><small class="text-muted">{{ $c->signatory_designation }}</small></td>
                    <td>
                        <a href="{{ route('admin.hr-document.index', ['company' => $c->id]) }}">{{ $c->documents_count }}</a>
                    </td>
                    <td>
                        <span class="badge badge-{{ $c->status ? 'success' : 'secondary' }}">{{ $c->status ? 'Active' : 'Inactive' }}</span>
                    </td>
                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown" title="Create document">
                                <i class="fas fa-file-signature"></i>
                            </button>
                            <div class="dropdown-menu">
                                @foreach(\App\Models\HrDocument::TYPES as $key => $label)
                                    <a class="dropdown-item" href="{{ route('admin.hr-document.create', ['type' => $key, 'company' => $c->id]) }}">{{ $label }}</a>
                                @endforeach
                            </div>
                        </div>
                        <a href="{{ route('admin.hr-company.edit', $c->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="{{ route('admin.hr-payroll.settings', ['company' => $c->id]) }}" class="btn btn-sm btn-secondary" title="Payroll settings"><i class="fas fa-sliders-h"></i></a>
                        <a href="{{ route('admin.hr-template.index', ['company' => $c->id]) }}" class="btn btn-sm btn-info" title="Document templates"><i class="fas fa-file-alt"></i></a>
                        <form method="POST" action="{{ route('admin.hr-company.destroy', $c->id) }}" style="display:inline;" onsubmit="return confirm('Delete this company?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">No companies yet. <a href="{{ route('admin.hr-company.create') }}">Add one</a> to start generating offer letters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
