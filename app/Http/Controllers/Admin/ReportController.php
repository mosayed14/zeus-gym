<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Staff;
use App\Models\Payment;
use App\Models\AttendanceLog;
use App\Models\StaffAttendance;
use App\Models\UserSubscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index');
    }

    public function revenue(Request $request): View
    {
        $year = $request->get('year', now()->year);

        $monthlyRevenue = Payment::where('status', 'approved')
            ->whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $totalRevenue = Payment::where('status', 'approved')->sum('amount');
        $thisYearRevenue = Payment::where('status', 'approved')->whereYear('created_at', $year)->sum('amount');
        $thisMonthRevenue = Payment::where('status', 'approved')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', $year)
            ->sum('amount');

        $stats = [
            'total_revenue' => $totalRevenue,
            'year_revenue' => $thisYearRevenue,
            'month_revenue' => $thisMonthRevenue,
            'pending_amount' => Payment::where('status', 'pending')->sum('amount'),
            'total_transactions' => Payment::where('status', 'approved')->count(),
        ];

        return view('admin.reports.revenue', compact('monthlyRevenue', 'stats', 'year'));
    }

    public function attendance(Request $request): View
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $subscriberAttendance = AttendanceLog::whereDate('check_in_time', '>=', $startDate)
            ->whereDate('check_in_time', '<=', $endDate)
            ->selectRaw('DATE(check_in_time) as date, COUNT(*) as total, COUNT(DISTINCT user_id) as unique_users')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $staffAttendance = StaffAttendance::whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->selectRaw('DATE(date) as date, COUNT(*) as total, SUM(delay_minutes) as total_delay, SUM(delay_deduction) as total_deduction')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $stats = [
            'total_subscriber_visits' => $subscriberAttendance->sum('total'),
            'unique_subscribers' => $subscriberAttendance->sum('unique_users'),
            'total_staff_days' => $staffAttendance->sum('total'),
            'total_delay_minutes' => $staffAttendance->sum('total_delay'),
            'total_deductions' => $staffAttendance->sum('total_deduction'),
            'avg_daily_subscribers' => $subscriberAttendance->count() > 0
                ? round($subscriberAttendance->sum('total') / $subscriberAttendance->count(), 1)
                : 0,
        ];

        return view('admin.reports.attendance', compact(
            'subscriberAttendance', 'staffAttendance', 'stats', 'startDate', 'endDate'
        ));
    }

    public function subscriptions(Request $request): View
    {
        $year = $request->get('year', now()->year);

        $planBreakdown = SubscriptionPlan::withCount(['userSubscriptions' => function($q) use ($year) {
            $q->whereYear('created_at', $year);
        }])->get();

        $monthlySubscriptions = UserSubscription::whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total, status')
            ->groupBy('month', 'status')
            ->orderBy('month')
            ->get();

        $stats = [
            'total' => UserSubscription::count(),
            'active' => UserSubscription::where('status', 'active')->count(),
            'expired' => UserSubscription::where('status', 'expired')->count(),
            'pending' => UserSubscription::where('status', 'pending')->count(),
            'new_this_year' => UserSubscription::whereYear('created_at', $year)->count(),
            'expiring_this_month' => UserSubscription::where('status', 'active')
                ->whereDate('end_date', '<=', now()->endOfMonth())
                ->whereDate('end_date', '>=', now())
                ->count(),
        ];

        return view('admin.reports.subscriptions', compact(
            'planBreakdown', 'monthlySubscriptions', 'stats', 'year'
        ));
    }

    public function staffPerformance(Request $request): View
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $staffPerformance = Staff::with(['attendance' => function($q) use ($month, $year) {
            $q->whereMonth('date', $month)->whereYear('date', $year);
        }])->get()->map(function ($staff) {
            $attendance = $staff->attendance;
            $presentDays = $attendance->where('status', 'present')->count();
            $lateDays = $attendance->where('delay_minutes', '>', 0)->count();
            $totalHours = $attendance->sum(function ($a) { return $a->getWorkingMinutes() / 60; });
            $totalDelay = $attendance->sum('delay_minutes');
            $totalDeductions = $attendance->sum(function ($a) {
                return $a->delay_minutes * ($a->user->userable->deduction_per_minute ?? 0);
            });

            return [
                'name' => $staff->name,
                'employee_id' => $staff->employee_id,
                'total_days' => $attendance->count(),
                'present_days' => $presentDays,
                'late_days' => $lateDays,
                'total_hours' => round($totalHours, 1),
                'avg_hours' => $presentDays > 0 ? round($totalHours / $presentDays, 1) : 0,
                'total_delay' => $totalDelay,
                'total_deductions' => round($totalDeductions, 2),
                'attendance_rate' => $attendance->count() > 0
                    ? round(($presentDays / $attendance->count()) * 100, 1)
                    : 0,
            ];
        })->sortByDesc('attendance_rate');

        return view('admin.reports.staff-performance', compact('staffPerformance', 'month', 'year'));
    }

    public function export(Request $request, string $type): JsonResponse
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $data = [];

        switch ($type) {
            case 'revenue':
                $data = Payment::where('status', 'approved')
                    ->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate)
                    ->with('user')
                    ->get()
                    ->map(function ($p) {
                        return [
                            'Date' => $p->created_at->format('Y-m-d'),
                            'User' => $p->user->email,
                            'Amount' => $p->amount,
                            'Method' => $p->payment_method,
                            'Status' => $p->status,
                        ];
                    });
                break;

            case 'attendance':
                $data = AttendanceLog::whereDate('check_in_time', '>=', $startDate)
                    ->whereDate('check_in_time', '<=', $endDate)
                    ->with('user')
                    ->get()
                    ->map(function ($a) {
                        return [
                            'Date' => $a->check_in_time->format('Y-m-d'),
                            'User' => $a->user->email,
                            'Check In' => $a->check_in_time->format('H:i:s'),
                            'Check Out' => $a->check_out_time?->format('H:i:s'),
                            'Duration (min)' => $a->getDurationMinutes(),
                        ];
                    });
                break;

            case 'subscriptions':
                $data = UserSubscription::whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate)
                    ->with(['user', 'subscriptionPlan'])
                    ->get()
                    ->map(function ($s) {
                        return [
                            'User' => $s->user->email,
                            'Plan' => $s->subscriptionPlan->name ?? 'N/A',
                            'Start' => $s->start_date?->format('Y-m-d'),
                            'End' => $s->end_date?->format('Y-m-d'),
                            'Sessions' => $s->remaining_sessions,
                            'Status' => $s->status,
                        ];
                    });
                break;
        }

        $csv = $this->arrayToCsv($data->toArray());

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, "report-{$type}-{$startDate}-{$endDate}.csv", [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function arrayToCsv(array $data): string
    {
        if (empty($data)) {
            return '';
        }

        $output = fopen('php://temp', 'r+');
        fputcsv($output, array_keys($data[0]));
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        return $csv;
    }
}
