<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Payment;
use App\Models\UserSubscription;

class ExportController extends Controller
{
    /**
     * Export subscription requests to Excel (CSV format)
     */
    public function exportSubscriptionRequests()
    {
        // Get subscription requests data
        $subscriptionRequests = UserSubscription::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        // Create CSV content
        $csvContent = "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
        $csvContent .= "الاسم,البريد الإلكتروني,الهاتف,الخطة,المبلغ,تاريخ الطلب,الحالة\n";

        foreach ($subscriptionRequests as $request) {
            $status = $request->status == 'active' ? 'نشط' : 
                     ($request->status == 'pending' ? 'في انتظار' : 'منتهي');
            
            $planName = $this->getPlanName($request->plan_id);
            
            $csvContent .= '"' . $request->user->name . '",';
            $csvContent .= '"' . $request->user->email . '",';
            $csvContent .= '"' . $request->user->phone . '",';
            $csvContent .= '"' . $planName . '",';
            $csvContent .= '"' . $request->amount . ' ج.م",';
            $csvContent .= '"' . $request->created_at->format('Y-m-d H:i') . '",';
            $csvContent .= '"' . $status . '"' . "\n";
        }

        // Create filename with date
        $filename = 'subscription_requests_' . date('Y-m-d_H-i-s') . '.csv';

        // Set headers for download
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        return response($csvContent, 200, $headers);
    }

    /**
     * Export payment requests to Excel (CSV format)
     */
    public function exportPaymentRequests()
    {
        // Get payment requests data
        $paymentRequests = Payment::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        // Create CSV content
        $csvContent = "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
        $csvContent .= "الاسم,البريد الإلكتروني,الهاتف,طريقة الدفع,المبلغ,تاريخ الطلب,الحالة,ملاحظات\n";

        foreach ($paymentRequests as $payment) {
            $status = $payment->status == 'approved' ? 'موافق عليه' : 
                     ($payment->status == 'pending' ? 'في انتظار' : 'مرفوض');
            
            $paymentMethod = $this->getPaymentMethodName($payment->payment_method);
            
            $csvContent .= '"' . $payment->user->name . '",';
            $csvContent .= '"' . $payment->user->email . '",';
            $csvContent .= '"' . $payment->user->phone . '",';
            $csvContent .= '"' . $paymentMethod . '",';
            $csvContent .= '"' . $payment->amount . ' ج.م",';
            $csvContent .= '"' . $payment->created_at->format('Y-m-d H:i') . '",';
            $csvContent .= '"' . $status . '",';
            $csvContent .= '"' . $payment->notes . '"' . "\n";
        }

        // Create filename with date
        $filename = 'payment_requests_' . date('Y-m-d_H-i-s') . '.csv';

        // Set headers for download
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        return response($csvContent, 200, $headers);
    }

    /**
     * Export users data to Excel (CSV format)
     */
    public function exportUsers()
    {
        // Get users data
        $users = User::with('roles')
            ->orderBy('created_at', 'desc')
            ->get();

        // Create CSV content
        $csvContent = "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
        $csvContent .= "الاسم,البريد الإلكتروني,الهاتف,الدور,حالة الحساب,تاريخ التسجيل,آخر تسجيل دخول\n";

        foreach ($users as $user) {
            $accountStatus = $user->account_status == 'active' ? 'نشط' : 
                           ($user->account_status == 'pending' ? 'في انتظار' : 'معلق');
            
            $role = $user->roles->first() ? $user->roles->first()->name : 'غير محدد';
            
            $csvContent .= '"' . $user->name . '",';
            $csvContent .= '"' . $user->email . '",';
            $csvContent .= '"' . $user->phone . '",';
            $csvContent .= '"' . $role . '",';
            $csvContent .= '"' . $accountStatus . '",';
            $csvContent .= '"' . $user->created_at->format('Y-m-d H:i') . '",';
            $csvContent .= '"' . ($user->last_login_at ? $user->last_login_at->format('Y-m-d H:i') : 'غير متوفر') . '"' . "\n";
        }

        // Create filename with date
        $filename = 'users_data_' . date('Y-m-d_H-i-s') . '.csv';

        // Set headers for download
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        return response($csvContent, 200, $headers);
    }

    /**
     * Get plan name by ID
     */
    private function getPlanName($planId)
    {
        $plans = [
            1 => 'خطة أساسية',
            2 => 'خطة متقدمة', 
            3 => 'خطة VIP',
        ];

        return $plans[$planId] ?? 'غير محدد';
    }

    /**
     * Get payment method name
     */
    private function getPaymentMethodName($method)
    {
        $methods = [
            'bank_transfer' => 'تحويل بنكي',
            'instapay' => 'انستا باي',
            'vodafone_cash' => 'فودافون كاش',
        ];

        return $methods[$method] ?? 'غير محدد';
    }
}
