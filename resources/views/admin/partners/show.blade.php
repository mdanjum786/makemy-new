@extends('admin.layouts.master-layouts')
@section('title', 'Partner Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Partner Details: {{ $partner->name }}</h3>
                    <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary float-right">
                        <i class="fas fa-arrow-left"></i> Back to Partners
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                @if($partner->logo)
                                    <img src="{{ asset('assets/images/partners/' . $partner->logo) }}" 
                                         alt="{{ $partner->name }}" 
                                         class="img-fluid" 
                                         style="max-width: 200px; max-height: 200px; object-fit: contain;">
                                @else
                                    <div class="bg-light p-5 text-muted">
                                        <i class="fas fa-image fa-3x"></i>
                                        <p class="mt-2">No Logo</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">ID:</th>
                                    <td>{{ $partner->id }}</td>
                                </tr>
                                <tr>
                                    <th>Name:</th>
                                    <td>{{ $partner->name }}</td>
                                </tr>
                                <tr>
                                    <th>Website:</th>
                                    <td>
                                        @if($partner->website_url)
                                            <a href="{{ $partner->website_url }}" target="_blank" class="text-primary">
                                                {{ $partner->website_url }}
                                            </a>
                                        @else
                                            <span class="text-muted">No Website</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Description:</th>
                                    <td>{{ $partner->description ?: 'No description' }}</td>
                                </tr>
                                <tr>
                                    <th>Sort Order:</th>
                                    <td>{{ $partner->sort_order }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge badge-{{ $partner->status ? 'success' : 'danger' }}">
                                            {{ $partner->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td>{{ $partner->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated:</th>
                                    <td>{{ $partner->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Partner
                        </a>
                        <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> All Partners
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
