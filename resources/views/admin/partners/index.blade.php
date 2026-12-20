@extends('admin.layouts.master-layouts')
@section('title', 'Partners List')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Our Partners</h3>
                    <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Partner
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Logo</th>
                                    <th>Name</th>
                                    <th>Website</th>
                                    <th>Sort Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($partners as $partner)
                                <tr>
                                    <td>{{ $partner->id }}</td>
                                    <td>
                                        @if($partner->logo)
                                            <img src="{{ asset('assets/images/partners/' . $partner->logo) }}" 
                                                 alt="{{ $partner->name }}" 
                                                 style="width: 50px; height: 50px; object-fit: contain;">
                                        @else
                                            <span class="text-muted">No Logo</span>
                                        @endif
                                    </td>
                                    <td>{{ $partner->name }}</td>
                                    <td>
                                        @if($partner->website_url)
                                            <a href="{{ $partner->website_url }}" target="_blank" class="text-primary">
                                                {{ $partner->website_url }}
                                            </a>
                                        @else
                                            <span class="text-muted">No Website</span>
                                        @endif
                                    </td>
                                    <td>{{ $partner->sort_order }}</td>
                                    <td>
                                        <span class="badge badge-{{ $partner->status ? 'success' : 'danger' }}">
                                            {{ $partner->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.partners.show', $partner) }}" 
                                               class="btn btn-info btn-sm" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.partners.edit', $partner) }}" 
                                               class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.partners.destroy', $partner) }}" 
                                                  method="POST" style="display: inline-block;"
                                                  onsubmit="return confirm('Are you sure you want to delete this partner?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No partners found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
