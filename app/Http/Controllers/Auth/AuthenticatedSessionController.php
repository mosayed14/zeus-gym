<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isSubscriber()) {
                $subscriber = $user->userable;
                if ($subscriber && $subscriber->account_status === 'pending') {
                    Auth::logout();
                    return response()->json([
                        'success' => false,
                        'message' => 'حسابك قيد المراجعة'
                    ], 403);
                }
                if ($subscriber && $subscriber->account_status === 'rejected') {
                    Auth::logout();
                    return response()->json([
                        'success' => false,
                        'message' => 'تم رفض حسابك'
                    ], 403);
                }
            }

            $user->update(['last_login_at' => now()]);

            $redirectUrl = route('account.dashboard');
            if ($user->isAdmin()) {
                $redirectUrl = route('admin.dashboard');
            } elseif ($user->isStaff()) {
                $redirectUrl = route('staff.dashboard');
            }

            return response()->json([
                'success' => true,
                'redirect' => $redirectUrl,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'بيانات الاعتماد غير صحيحة'
        ], 401);
    }

    public function destroy(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['success' => true]);
    }
}
