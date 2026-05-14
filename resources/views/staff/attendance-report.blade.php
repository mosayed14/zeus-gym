@extends('layouts.app')

@section('title', 'Staff Attendance Report')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Staff Attendance Report</h5>
                    <a href="{{ route('staff.attendance-dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('staff.attendance-report') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="start_date">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                       value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="end_date">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                       value="{{ request('end_date', now()->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="staff_id">Staff Member</label>
                                <select class="form-control" id="staff_id" name="staff_id">
                                    <option value="">All Staff</option>
                                    @foreach(\App\Models\User::role('Staff')->orderBy('name')->get() as $staff)
                                        <option value="{{ $staff->id }}" {{ request('staff_id') == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Statistics -->
                    @if($attendance->count() > 0)
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <h6 class="card-title">Present Days</h6>
                                        <h4>{{ $attendance->where('status', 'present')->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <h6 class="card-title">Late Days</h6>
                                        <h4>{{ $attendance->where('status', 'late')->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body">
                                        <h6 class="card-title">Absent Days</h6>
                                        <h4>{{ $attendance->where('status', 'absent')->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <h6 class="card-title">Total Deductions</h6>
                                        <h4>${{ number_format($attendance->sum(function($record) { return $record->user->calculateDailyDeduction($record->delay_minutes); }), 2) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Attendance Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Staff Name</th>
                                    <th>Date</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Delay (minutes)</th>
                                    <th>Status</th>
                                    <th>Deduction</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendance as $record)
                                    <tr>
                                        <td>{{ $record->user->name }}</td>
                                        <td>{{ $record->date->format('M d, Y') }}</td>
                                        <td>{{ $record->check_in_time ? $record->check_in_time->format('h:i A') : 'N/A' }}</td>
                                        <td>{{ $record->check_out_time ? $record->check_out_time->format('h:i A') : 'N/A' }}</td>
                                        <td>{{ $record->delay_minutes }}</td>
                                        <td>
                                            <span class="badge badge-{{ $record->status == 'present' ? 'success' : ($record->status == 'late' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($record->status) }}
                                            </span>
                                        </td>
                                        <td>${{ number_format($record->user->calculateDailyDeduction($record->delay_minutes), 2) }}</td>
                                        <td>{{ $record->notes ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No attendance records found for the selected period</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Export Button -->
                    @if($attendance->count() > 0)
                        <div class="mt-3">
                            <button class="btn btn-success" onclick="exportToExcel()">
                                <i class="fas fa-file-excel"></i> Export to Excel
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function exportToExcel() {
    // Simple CSV export (can be enhanced with proper Excel library)
    let csv = 'Staff Name,Date,Check In,Check Out,Delay (minutes),Status,Deduction,Notes\n';
    
    @foreach($attendance as $record)
        csv += '{{ $record->user->name }},{{ $record->date->format('Y-m-d') }},{{ $record->check_in_time ? $record->check_in_time->format('h:i A') : 'N/A' }},{{ $record->check_out_time ? $record->check_out_time->format('h:i A') : 'N/A' }},{{ $record->delay_minutes }},{{ ucfirst($record->status) }},${{ number_format($record->user->calculateDailyDeduction($record->delay_minutes), 2) }},{{ $record->notes ?? 'N/A' }}\n';
    @endforeach
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'attendance_report_{{ now()->format('Y-m-d') }}.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}
</script>
@endsection
@endsection
