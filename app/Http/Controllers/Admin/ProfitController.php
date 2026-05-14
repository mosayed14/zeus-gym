<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\UserSubscription;
use App\Models\Staff;
use App\Models\StaffAttendance;
use App\Models\AttendanceLog;
use Illuminate\Http\Request;

class ProfitController extends Controller
{
    public function index()
    {
        $password = config('app.profit_password', '123456');
        return view('admin.profits.login', compact('password'));
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required|string']);

        $validPassword = config('app.profit_password', '123456');

        if ($request->password !== $validPassword) {
            return redirect()->back()->with('error', 'كلمة المرور غير صحيحة');
        }

        session(['profit_access' => true]);
        return redirect()->route('admin.profits.show');
    }

    public function show(Request $request)
    {
        if (!session('profit_access')) {
            return redirect()->route('admin.profits.index');
        }

        $selectedMonth = $request->input('month', now()->month);
        $selectedYear = $request->input('year', now()->year);
        $selectedDate = now()->setYear($selectedYear)->setMonth($selectedMonth);

        $monthStart = $selectedDate->copy()->startOfMonth();
        $yearStart = $selectedDate->copy()->startOfYear();

        // Revenue from approved payments
        $monthlyRevenue = Payment::where('status', 'approved')
            ->whereBetween('created_at', [$monthStart, $selectedDate->copy()->endOfMonth()])
            ->sum('amount');

        $yearlyRevenue = Payment::where('status', 'approved')
            ->whereBetween('created_at', [$yearStart, $selectedDate->copy()->endOfYear()])
            ->sum('amount');

        // Revenue from subscriptions created in that period
        $monthlySubscriptionRevenue = UserSubscription::where('user_subscriptions.status', 'active')
            ->whereMonth('user_subscriptions.created_at', $selectedMonth)
            ->whereYear('user_subscriptions.created_at', $selectedYear)
            ->join('subscription_plans', 'user_subscriptions.subscription_plan_id', '=', 'subscription_plans.id')
            ->sum('subscription_plans.price');

        // Expenses
        $monthlyExpenses = Expense::whereBetween('purchase_date', [$monthStart->format('Y-m-d'), $selectedDate->copy()->endOfMonth()->format('Y-m-d')])
            ->sum('price');

        $yearlyExpenses = Expense::whereBetween('purchase_date', [$yearStart->format('Y-m-d'), $selectedDate->copy()->endOfYear()->format('Y-m-d')])
            ->sum('price');

        // Staff salaries
        $activeStaffCount = Staff::where('employment_status', 'active')->count();
        $averageSalary = config('gym.average_salary', 3000);
        $monthlySalaries = $activeStaffCount * $averageSalary;

        $monthlyLateDeductions = StaffAttendance::whereMonth('date', $selectedMonth)
            ->whereYear('date', $selectedYear)
            ->where('delay_minutes', '>', 0)
            ->sum('delay_minutes') * 5;

        $netSalaries = $monthlySalaries - $monthlyLateDeductions;

        $totalMonthlyRevenue = $monthlyRevenue + $monthlySubscriptionRevenue;
        $totalYearlyRevenue = $yearlyRevenue;

        $monthlyProfit = $totalMonthlyRevenue - $monthlyExpenses - $netSalaries;
        $yearlyProfit = $totalYearlyRevenue - $yearlyExpenses - ($activeStaffCount * $averageSalary * $selectedMonth);

        // Monthly breakdown for chart (last 12 months relative to selected)
        $monthlyBreakdown = [];
        for ($i = 11; $i >= 0; $i--) {
            $m = $selectedDate->copy()->subMonths($i);
            $rev = Payment::where('status', 'approved')
                ->whereMonth('created_at', $m->month)
                ->whereYear('created_at', $m->year)
                ->sum('amount');
            $exp = Expense::whereMonth('purchase_date', $m->month)
                ->whereYear('purchase_date', $m->year)
                ->sum('price');
            $sal = $activeStaffCount * $averageSalary;
            $monthlyBreakdown[] = [
                'month' => $m->format('M Y'),
                'revenue' => $rev,
                'expenses' => $exp,
                'salaries' => $sal,
                'profit' => $rev - $exp - $sal,
            ];
        }

        $months = [
            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'إبريل',
            5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
            9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
        ];
        $currentYear = now()->year;

        return view('admin.profits.show', compact(
            'monthlyRevenue', 'yearlyRevenue', 'monthlySubscriptionRevenue',
            'monthlyExpenses', 'yearlyExpenses', 'activeStaffCount',
            'averageSalary', 'monthlySalaries', 'monthlyLateDeductions',
            'netSalaries', 'totalMonthlyRevenue', 'totalYearlyRevenue',
            'monthlyProfit', 'yearlyProfit', 'monthlyBreakdown',
            'selectedMonth', 'selectedYear', 'months', 'currentYear'
        ));
    }

    public function logout()
    {
        session()->forget('profit_access');
        return redirect()->route('admin.profits.index');
    }
}
