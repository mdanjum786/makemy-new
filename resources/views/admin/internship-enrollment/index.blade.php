@extends('admin.layouts.master-layouts')
@section('title', 'Internship Enrollments')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="fas fa-user-graduate"></i> Internship Enrollments</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    {{-- Filters --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-3">
                    <select name="program_id" class="form-control form-control-sm">
                        <option value="">All Programs</option>
                        @foreach($programs as $p)
                            <option value="{{ $p->id }}" {{ request('program_id') == $p->id ? 'selected' : '' }}>{{ $p->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-control form-control-sm">
                        <option value="">All Statuses</option>
                        <option value="enrolled"    {{ request('status') == 'enrolled'    ? 'selected' : '' }}>Enrolled</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed"   {{ request('status') == 'completed'   ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled"   {{ request('status') == 'cancelled'   ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="payment_status" class="form-control form-control-sm">
                        <option value="">All Payments</option>
                        <option value="paid"    {{ request('payment_status') == 'paid'    ? 'selected' : '' }}>Paid</option>
                        <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed"  {{ request('payment_status') == 'failed'  ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                    <a href="{{ route('admin.internship-enrollment.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Program</th>
                        <th>Fee Paid</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Enrolled On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $e)
                        <tr>
                            <td>{{ $e->id }}</td>
                            <td>
                                <strong>{{ $e->user->name ?? '—' }}</strong>
                                <small class="d-block text-muted">{{ $e->user->email ?? '' }}</small>
                            </td>
                            <td>{{ $e->program->title ?? '—' }}</td>
                            <td>₹{{ number_format($e->fee_paid, 2) }}</td>
                            <td>
                                @if($e->payment_status === 'paid')
                                    <span class="badge badge-success">Paid</span>
                                @elseif($e->payment_status === 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @else
                                    <span class="badge badge-danger">Failed</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $colors = ['enrolled'=>'info','in_progress'=>'primary','completed'=>'success','cancelled'=>'secondary'];
                                    $color  = $colors[$e->status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $color }}">{{ ucfirst(str_replace('_',' ',$e->status)) }}</span>
                            </td>
                            <td>{{ $e->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.internship-enrollment.show', $e->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4">No enrollments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($enrollments->hasPages())
            <div class="card-footer">{{ $enrollments->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection
