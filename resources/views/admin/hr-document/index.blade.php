@extends('admin.layouts.master-layouts')
@section('title', 'HR Documents')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
    <h4 class="mb-0"><i class="fas fa-file-signature"></i> HR Documents</h4>
    <div class="btn-group">
        <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
            <i class="fas fa-plus"></i> New Document
        </button>
        <div class="dropdown-menu dropdown-menu-right">
            @foreach(\App\Models\HrDocument::TYPES as $key => $label)
                <a class="dropdown-item" href="{{ route('admin.hr-document.create', ['type' => $key]) }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
@endif

<form method="GET" class="card card-body py-2 mb-3">
    <div class="form-row align-items-end">
        <div class="col-md-4 mb-1">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search employee, reference no or title">
        </div>
        <div class="col-md-3 mb-1">
            <select name="type" class="form-control form-control-sm">
                <option value="">All document types</option>
                @foreach(\App\Models\HrDocument::TYPES as $key => $label)
                    <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 mb-1">
            <select name="company" class="form-control form-control-sm">
                <option value="">All companies</option>
                @foreach($companies as $c)
                    <option value="{{ $c->id }}" {{ (string) request('company') === (string) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 mb-1">
            <button class="btn btn-sm btn-secondary"><i class="fas fa-filter"></i> Filter</button>
            <a href="{{ route('admin.hr-document.index') }}" class="btn btn-sm btn-link">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="thead-dark">
                <tr>
                    <th>Ref No.</th>
                    <th>Employee</th>
                    <th>Document</th>
                    <th>Company</th>
                    <th>Issue Date</th>
                    <th>Author</th>
                    <th>Modified</th>
                    <th style="width:230px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                <tr>
                    <td><small>{{ $doc->reference_no ?: '—' }}</small></td>
                    <td>
                        <strong>{{ $doc->employee_name }}</strong>
                        @if($doc->field('designation'))<br><small class="text-muted">{{ $doc->field('designation') }}</small>@endif
                        @if($doc->user)<br><small><i class="fas fa-user text-muted"></i> {{ $doc->user->email }}</small>@endif
                    </td>
                    <td>{{ $doc->title }}<br><span class="badge badge-info">{{ $doc->typeLabel() }}</span></td>
                    <td>{{ optional($doc->company)->name }}</td>
                    <td>{{ optional($doc->issue_date)->format('d M Y') }}</td>
                    <td><small>{{ $doc->author ?: (optional($doc->company)->signatory_name ?: '—') }}</small></td>
                    <td><small title="Created {{ $doc->created_at->format('d M Y, h:i A') }}">{{ $doc->updated_at->format('d M Y') }}<br>{{ $doc->updated_at->format('h:i A') }}</small></td>
                    <td>
                        <a href="{{ route('admin.hr-document.print', $doc->id) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Preview"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.hr-document.download', [$doc->id, 'pdf']) }}" class="btn btn-sm btn-danger" title="Download PDF"><i class="fas fa-file-pdf"></i></a>
                        <a href="{{ route('admin.hr-document.download', [$doc->id, 'docx']) }}" class="btn btn-sm btn-primary" title="Download Word"><i class="fas fa-file-word"></i></a>
                        <a href="{{ route('admin.hr-document.edit', $doc->id) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                        <a href="{{ route('admin.hr-document.create', ['duplicate' => $doc->id]) }}" class="btn btn-sm btn-secondary" title="Duplicate"><i class="fas fa-copy"></i></a>
                        <form method="POST" action="{{ route('admin.hr-document.destroy', $doc->id) }}" style="display:inline;" onsubmit="return confirm('Delete this document?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">No documents yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($documents->hasPages())
        <div class="card-footer">{{ $documents->links('pagination::bootstrap-4') }}</div>
    @endif
</div>
@endsection
