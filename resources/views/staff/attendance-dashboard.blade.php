@extends('layouts.app')

@section('title', 'Staff Attendance Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Staff Attendance Dashboard</h5>
                    <div>
                        <a href="{{ route('staff.attendance-report') }}" class="btn btn-info">
                            <i class="fas fa-file-alt"></i> Generate Report
                        </a>
                        <a href="{{ route('staff.index') }}" class="btn btn-secondary">
                            <i class="fas fa-users"></i> Staff Management
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Present</h5>
                                    <h3>{{ $presentCount }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Late</h5>
                                    <h3>{{ $lateCount }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Absent</h5>
                                    <h3>{{ $absentCount }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Staff</h5>
                                    <h3>{{ $presentCount + $lateCount + $absentCount }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Attendance -->
                    <h6>Today's Recent Check-ins</h6>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Staff Name</th>
                                    <th>Check In Time</th>
                                    <th>Check Out Time</th>
                                    <th>Delay (minutes)</th>
                                    <th>Status</th>
                                    <th>Deduction</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAttendance as $attendance)
                                    <tr>
                                        <td>{{ $attendance->user->name }}</td>
                                        <td>{{ $attendance->check_in_time ? $attendance->check_in_time->format('h:i A') : 'N/A' }}</td>
                                        <td>{{ $attendance->check_out_time ? $attendance->check_out_time->format('h:i A') : 'N/A' }}</td>
                                        <td>{{ $attendance->delay_minutes }}</td>
                                        <td>
                                            <span class="badge badge-{{ $attendance->status == 'present' ? 'success' : ($attendance->status == 'late' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($attendance->status) }}
                                            </span>
                                        </td>
                                        <td>${{ number_format($attendance->user->calculateDailyDeduction($attendance->delay_minutes), 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No attendance records for today</td>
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
