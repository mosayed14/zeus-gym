<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\UserSubscription;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function checkout(Request $request)
    {
        $bookingData = [
            'booking_id' => $request->get('booking_id'),
            'class_name' => $request->get('class_name'),
            'class_date' => $request->get('class_date'),
            'class_time' => $request->get('class_time'),
            'amount' => $request->get('amount', 150),
        ];

        return view('payment.checkout', $bookingData);
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:bank_transfer,instapay,vodafone_cash',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'notes' => 'nullable|string',
        ]);

        $screenshotPath = null;
        if ($request->hasFile('payment_screenshot')) {
            $file = $request->file('payment_screenshot');
            $filename = 'payment_' . time() . '_' . Auth::id() . '.' . $file->getClientOriginalExtension();
            $screenshotPath = $file->storeAs('payments/screenshots', $filename, 'public');
        }

        $payment = Payment::create([
            'user_id' => Auth::id(),
            'amount' => $request->get('amount', 150),
            'payment_method' => $request->payment_method,
            'payment_screenshot' => $screenshotPath,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        Notification::create([
            'user_id' => User::role('Admin')->first()?->id ?? 1,
            'type' => 'new_payment',
            'title' => 'طلب دفع جديد',
            'message' => 'طلب دفع جديد بقيمة ' . $payment->amount,
            'data' => ['payment_id' => $payment->id],
        ]);

        return redirect()->route('payment.confirmation', [
            'amount' => $payment->amount,
            'payment_method' => $payment->payment_method,
        ]);
    }

    public function confirmation(Request $request)
    {
        return view('payment.confirmation', [
            'amount' => $request->get('amount'),
            'payment_method' => $request->get('payment_method'),
        ]);
    }

    public function paymentRequests()
    {
        $payments = Payment::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $users = User::whereHas('roles', function($q) {
            $q->whereNotIn('name', ['Admin', 'Super Admin']);
        })->orderBy('email')->get();

        return view('admin.payment-requests', compact('payments', 'users'));
    }

    public function approvePayment(Request $request, $paymentId)
    {
        $payment = Payment::findOrFail($paymentId);

        $payment->update(['status' => 'approved']);

        if ($payment->user_subscription_id) {
            $subscription = UserSubscription::find($payment->user_subscription_id);
            if ($subscription) {
                $subscription->update([
                    'status' => 'active',
                    'start_date' => now(),
                    'end_date' => $subscription->end_date ?? now()->addMonth(),
                ]);
            }
        }

        Notification::create([
            'user_id' => $payment->user_id,
            'type' => 'payment_approved',
            'title' => 'تمت الموافقة على الدفع',
            'message' => 'تمت الموافقة على دفعتك بقيمة ' . $payment->amount,
        ]);

        return redirect()->back()->with('success', 'تم قبول الدفع بنجاح!');
    }

    public function rejectPayment(Request $request, $paymentId)
    {
        $payment = Payment::findOrFail($paymentId);
        $payment->update(['status' => 'rejected']);

        Notification::create([
            'user_id' => $payment->user_id,
            'type' => 'payment_rejected',
            'title' => 'تم رفض الدفع',
            'message' => 'تم رفض دفعتك بقيمة ' . $payment->amount . ' - يرجى التواصل مع الإدارة',
        ]);

        return redirect()->back()->with('success', 'تم رفض الدفع!');
    }

    public function editPayment(Request $request, $paymentId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:bank_transfer,instapay,vodafone_cash',
            'notes' => 'nullable|string|max:500',
        ]);

        $payment = Payment::findOrFail($paymentId);
        $payment->update([
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث بيانات الدفع بنجاح'
        ]);
    }

    public function addPayment(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:bank_transfer,instapay,vodafone_cash',
            'notes' => 'nullable|string|max:500',
        ]);

        $payment = Payment::create([
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        Notification::create([
            'user_id' => User::role('Admin')->first()?->id ?? 1,
            'type' => 'new_payment',
            'title' => 'طلب دفع جديد',
            'message' => 'طلب دفع جديد بقيمة ' . $payment->amount,
            'data' => ['payment_id' => $payment->id],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الدفع بنجاح'
        ]);
    }
}
