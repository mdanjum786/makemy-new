@extends('admin.layouts.master-layouts')

@section('title', 'Dashboard')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $stats['total_users'] }}</h3>
                        <p>Total Users</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <a href="{{ route('admin.user.list') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['total_courses'] }}</h3>
                        <p>Total Courses</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                    <a href="{{ route('admin.course.list') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stats['total_blogs'] }}</h3>
                        <p>Total Blogs</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-document-text"></i>
                    </div>
                    <a href="{{ route('admin.blog.list') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $stats['total_enquiries'] }}</h3>
                        <p>Total Enquiries</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-email"></i>
                    </div>
                    <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Additional Statistics Row -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ $stats['total_categories'] }}</h3>
                        <p>Categories</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-folder"></i>
                    </div>
                    <a href="{{ route('admin.category.list') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $stats['total_partners'] }}</h3>
                        <p>Partners</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-people"></i>
                    </div>
                    <a href="{{ route('admin.partners.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>{{ $stats['active_courses'] }}</h3>
                        <p>Active Courses</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-checkmark"></i>
                    </div>
                    <a href="{{ route('admin.course.list') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-light">
                    <div class="inner">
                        <h3>{{ $stats['recent_users'] }}</h3>
                        <p>New Users (7 days)</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <a href="{{ route('admin.user.list') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Charts and Recent Activity -->
        <div class="row">
            <!-- Chart -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Monthly Statistics</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="monthlyChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activities -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Activities</h3>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            @if($recent_users->count() > 0)
                                <div class="time-label">
                                    <span class="bg-red">New Users</span>
                                </div>
                                @foreach($recent_users->take(3) as $user)
                                <div>
                                    <i class="fas fa-user bg-blue"></i>
                                    <div class="timeline-item">
                                        <span class="time"><i class="fas fa-clock"></i> {{ $user->created_at->diffForHumans() }}</span>
                                        <h3 class="timeline-header">{{ $user->name }}</h3>
                                        <div class="timeline-body">{{ $user->email }}</div>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                            
                            @if($recent_courses->count() > 0)
                                <div class="time-label">
                                    <span class="bg-green">New Courses</span>
                                </div>
                                @foreach($recent_courses->take(2) as $course)
                                <div>
                                    <i class="fas fa-book bg-green"></i>
                                    <div class="timeline-item">
                                        <span class="time"><i class="fas fa-clock"></i> {{ $course->created_at->diffForHumans() }}</span>
                                        <h3 class="timeline-header">{{ $course->name }}</h3>
                                        <div class="timeline-body">{{ Str::limit($course->description, 50) }}</div>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Data Tables -->
        <div class="row">
            <!-- Recent Users -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Users</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recent_users as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Courses -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Courses</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Course Name</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recent_courses as $course)
                                    <tr>
                                        <td>{{ Str::limit($course->name, 30) }}</td>
                                        <td>
                                            <span class="badge badge-{{ $course->status ? 'success' : 'danger' }}">
                                                {{ $course->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $course->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/chart.js/Chart.min.js') }}"></script>
<script>
$(function () {
    'use strict'
    
    // Monthly Chart
    var ctx = document.getElementById('monthlyChart').getContext('2d');
    var monthlyChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Users',
                data: [
                    {{ $monthly_users[1] ?? 0 }}, {{ $monthly_users[2] ?? 0 }}, {{ $monthly_users[3] ?? 0 }}, {{ $monthly_users[4] ?? 0 }},
                    {{ $monthly_users[5] ?? 0 }}, {{ $monthly_users[6] ?? 0 }}, {{ $monthly_users[7] ?? 0 }}, {{ $monthly_users[8] ?? 0 }},
                    {{ $monthly_users[9] ?? 0 }}, {{ $monthly_users[10] ?? 0 }}, {{ $monthly_users[11] ?? 0 }}, {{ $monthly_users[12] ?? 0 }}
                ],
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }, {
                label: 'Courses',
                data: [
                    {{ $monthly_courses[1] ?? 0 }}, {{ $monthly_courses[2] ?? 0 }}, {{ $monthly_courses[3] ?? 0 }}, {{ $monthly_courses[4] ?? 0 }},
                    {{ $monthly_courses[5] ?? 0 }}, {{ $monthly_courses[6] ?? 0 }}, {{ $monthly_courses[7] ?? 0 }}, {{ $monthly_courses[8] ?? 0 }},
                    {{ $monthly_courses[9] ?? 0 }}, {{ $monthly_courses[10] ?? 0 }}, {{ $monthly_courses[11] ?? 0 }}, {{ $monthly_courses[12] ?? 0 }}
                ],
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endpush
