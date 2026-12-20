@extends('admin.layouts.master-layouts')
@section('title', 'Enrollment #' . $enrollment->id)
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="fas fa-user-graduate"></i> Enrollment #{{ $enrollment->id }}</h4>
        <a href="{{ route('admin.internship-enrollment.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    @foreach(['success','error','info'] as $flash)
        @if(session($flash))
            <div class="alert alert-{{ $flash === 'error' ? 'danger' : $flash }} alert-dismissible">
                {{ session($flash) }}<button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif
    @endforeach
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="row">
        {{-- ── Left: Enrollment details + status update ── --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-gradient-info text-white"><h5 class="mb-0">Enrollment Details</h5></div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr><th width="160">User</th><td>{{ $enrollment->user->name ?? '—' }}<br><small class="text-muted">{{ $enrollment->user->email ?? '' }}</small></td></tr>
                        <tr><th>Program</th><td>{{ $enrollment->program->title ?? '—' }}</td></tr>
                        <tr><th>Fee Paid</th><td>₹{{ number_format($enrollment->fee_paid, 2) }}</td></tr>
                        <tr><th>Payment</th>
                            <td>
                                @if($enrollment->payment_status === 'paid') <span class="badge badge-success">Paid</span>
                                @elseif($enrollment->payment_status === 'pending') <span class="badge badge-warning">Pending</span>
                                @else <span class="badge badge-danger">Failed</span>@endif
                                @if($enrollment->payment_at)
                                    <small class="text-muted ml-1">{{ $enrollment->payment_at->format('d M Y H:i') }}</small>
                                @endif
                            </td>
                        </tr>
                        <tr><th>Razorpay Order</th><td><code>{{ $enrollment->razorpay_order_id ?? '—' }}</code></td></tr>
                        <tr><th>Razorpay Payment</th><td><code>{{ $enrollment->razorpay_payment_id ?? '—' }}</code></td></tr>
                        <tr><th>Status</th><td><span class="badge badge-primary">{{ ucfirst(str_replace('_',' ',$enrollment->status)) }}</span></td></tr>
                        <tr><th>Start</th><td>{{ $enrollment->start_date?->format('d M Y') ?? '—' }}</td></tr>
                        <tr><th>End</th><td>{{ $enrollment->end_date?->format('d M Y') ?? '—' }}</td></tr>
                        <tr><th>Completed</th><td>{{ $enrollment->completed_at?->format('d M Y H:i') ?? '—' }}</td></tr>
                        <tr><th>Enrolled On</th><td>{{ $enrollment->created_at->format('d M Y H:i') }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header"><h5 class="mb-0">Update Enrollment</h5></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.internship-enrollment.update', $enrollment->id) }}">
                        @csrf @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control form-control-sm">
                                    @foreach(['enrolled','in_progress','completed','cancelled'] as $s)
                                        <option value="{{ $s }}" {{ $enrollment->status == $s ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_',' ',$s)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Start Date</label>
                                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $enrollment->start_date?->format('Y-m-d') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>End Date</label>
                                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $enrollment->end_date?->format('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Admin Notes</label>
                            <textarea name="admin_notes" class="form-control form-control-sm" rows="2">{{ $enrollment->admin_notes }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── Right: Certificate ── --}}
        <div class="col-md-6">
            @php $cert = $enrollment->certificate; @endphp
            <div class="card">
                <div class="card-header bg-gradient-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-certificate mr-1"></i> Certificate</h5>
                    @if($cert)
                        <div class="d-flex" style="gap:6px;">
                            {{-- Publish/Unpublish --}}
                            <form method="POST" action="{{ route('admin.internship-enrollment.publish-certificate', $enrollment->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $cert->is_published ? 'btn-warning' : 'btn-light' }}">
                                    <i class="fas fa-{{ $cert->is_published ? 'eye-slash' : 'eye' }}"></i>
                                    {{ $cert->is_published ? 'Unpublish' : 'Publish' }}
                                </button>
                            </form>
                            {{-- Admin Download --}}
                            <a href="{{ route('admin.internship-enrollment.download-certificate', $enrollment->id) }}"
                               class="btn btn-sm btn-light" title="Download certificate HTML">
                                <i class="fas fa-download"></i> Download
                            </a>
                            {{-- Email to User --}}
                            <form method="POST" action="{{ route('admin.internship-enrollment.email-certificate', $enrollment->id) }}"
                                  onsubmit="return confirm('Send certificate to {{ $enrollment->user->email }}?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-info">
                                    <i class="fas fa-envelope"></i> Email User
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="card-body">
                    @if($cert)
                        <table class="table table-sm table-borderless mb-3">
                            <tr><th width="160">Certificate No.</th><td><code>{{ $cert->certificate_number }}</code></td></tr>
                            <tr><th>Company</th><td>{{ $cert->issued_by_company }}</td></tr>
                            <tr><th>Signatory</th><td>{{ $cert->issued_by_name }} @if($cert->issued_by_designation)({{ $cert->issued_by_designation }})@endif</td></tr>
                            <tr><th>Issue Date</th><td>{{ $cert->issue_date?->format('d M Y') }}</td></tr>
                            <tr><th>Published</th><td>
                                @if($cert->is_published)
                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Yes – user can download</span>
                                @else
                                    <span class="badge badge-secondary">No</span>
                                @endif
                            </td></tr>
                            @if($cert->logo_path && file_exists(public_path('assets/certificates/'.$cert->logo_path)))
                            <tr><th>Logo</th><td><img src="{{ asset('assets/certificates/'.$cert->logo_path) }}" height="36" style="object-fit:contain;"></td></tr>
                            @endif
                            @if($cert->signature_path && file_exists(public_path('assets/certificates/'.$cert->signature_path)))
                            <tr><th>Signature</th><td><img src="{{ asset('assets/certificates/'.$cert->signature_path) }}" height="32" style="object-fit:contain;"></td></tr>
                            @endif
                        </table>
                    @else
                        @if(!$enrollment->isCompleted())
                            <div class="alert alert-warning mb-3">
                                <i class="fas fa-info-circle"></i> Mark enrollment as <strong>Completed</strong> first to generate a certificate.
                            </div>
                        @else
                            <p class="text-muted mb-3">No certificate yet. Fill the form below to generate one.</p>
                        @endif
                    @endif

                    @if($enrollment->isCompleted())
                        <hr>
                        <h6 class="font-weight-bold">{{ $cert ? 'Regenerate' : 'Generate' }} Certificate</h6>
                        <p class="text-muted small mb-3">Choose a company — its logo and signature will be used automatically.</p>

                        @if($companies->isEmpty())
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                No companies configured.
                                <a href="{{ route('admin.certificate-company.create') }}">Add a company first</a>.
                            </div>
                        @else
                        <form method="POST" action="{{ route('admin.internship-enrollment.generate-certificate', $enrollment->id) }}">
                            @csrf
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label>Issuing Company <span class="text-danger">*</span></label>
                                    <select name="company_id" class="form-control form-control-sm" required>
                                        <option value="">— Select company —</option>
                                        @foreach($companies as $co)
                                            <option value="{{ $co->id }}"
                                                {{ (old('company_id') == $co->id || ($co->is_default && !old('company_id'))) ? 'selected' : '' }}>
                                                {{ $co->name }} – {{ $co->signatory_name }}
                                                {{ $co->is_default ? '(default)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <label>Issue Date <span class="text-danger">*</span></label>
                                    <input type="date" name="issue_date" class="form-control form-control-sm"
                                           value="{{ old('issue_date', $cert?->issue_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-save mr-1"></i> {{ $cert ? 'Regenerate Certificate' : 'Generate Certificate' }}
                            </button>
                        </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
