@extends('admin.layouts.master-layouts')
@section('title', 'Document Templates')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
    <h4 class="mb-0"><i class="fas fa-file-alt"></i> Document Templates</h4>
    @if($companies->isNotEmpty())
        <form method="GET" class="form-inline">
            <label class="mr-2">Company</label>
            <select name="company" class="form-control form-control-sm" onchange="this.form.submit()">
                @foreach($companies as $c)
                    <option value="{{ $c->id }}" {{ optional($company)->id === $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </form>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
@endif

@if(!$company)
    <div class="alert alert-warning">Add an <a href="{{ route('admin.hr-company.create') }}">HR company</a> first — templates are kept per company.</div>
@else
    <div class="callout callout-info py-2">
        Each company can have its own wording for every document type. The <strong>default</strong> template is preselected on new documents;
        the text can still be edited per document. Documents without a template use the built-in standard wording.
        <form method="POST" action="{{ route('admin.hr-template.install', $company->id) }}" class="d-inline ml-2">
            @csrf
            <button class="btn btn-sm btn-outline-primary"><i class="fas fa-magic"></i> Add all starter templates</button>
        </form>
    </div>

    <div class="row">
        @foreach(\App\Models\HrDocument::TYPES as $type => $label)
            <div class="col-lg-6">
                <div class="card card-outline card-primary">
                    <div class="card-header d-flex align-items-center">
                        <h3 class="card-title">{{ $label }}</h3>
                        <a href="{{ route('admin.hr-template.create', ['company' => $company->id, 'type' => $type]) }}" class="btn btn-sm btn-primary ml-auto">
                            <i class="fas fa-plus"></i> Add
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            @forelse($templates[$type] ?? [] as $t)
                                <tr>
                                    <td>
                                        <strong>{{ $t->name }}</strong>
                                        @if($t->is_default)<span class="badge badge-success ml-1">Default</span>@endif
                                        <br><small class="text-muted">Updated {{ $t->updated_at->format('d M Y') }}</small>
                                    </td>
                                    <td class="text-right text-nowrap">
                                        <a href="{{ route('admin.hr-document.create', ['type' => $type, 'company' => $company->id, 'template' => $t->id]) }}" class="btn btn-sm btn-outline-success" title="New document with this template"><i class="fas fa-file-signature"></i></a>
                                        <a href="{{ route('admin.hr-template.edit', $t->id) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form method="POST" action="{{ route('admin.hr-template.destroy', $t->id) }}" class="d-inline" onsubmit="return confirm('Delete this template?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="text-muted py-3 px-3">No template — documents use the built-in standard wording.</td></tr>
                            @endforelse
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
