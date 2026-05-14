<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class WebController extends Controller
{
    public function showLogin()
    {
        return view('auth.login_simple');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isSubscriber()) {
                $subscriber = $user->userable;
                if ($subscriber && $subscriber->account_status === 'pending') {
                    Auth::logout();
                    return redirect()->back()
                        ->withErrors(['email' => 'حسابك قيد المراجعة. يرجى الانتظار حتى تتم الموافقة على حسابك.'])
                        ->withInput($request->only('email'));
                }
                if ($subscriber && $subscriber->account_status === 'rejected') {
                    Auth::logout();
                    return redirect()->back()
                        ->withErrors(['email' => 'تم رفض حسابك. يرجى التواصل مع الإدارة.'])
                        ->withInput($request->only('email'));
                }
            }

            $user->update(['last_login_at' => now()]);

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            if ($user->isStaff()) {
                return redirect()->route('staff.dashboard');
            }
            return redirect()->route('account.dashboard');
        }

        return redirect()->back()
            ->withErrors(['email' => 'بيانات الاعتماد غير صحيحة'])
            ->withInput($request->only('email'));
    }

    public function showRegister()
    {
        return view('auth.register_simple');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'terms' => 'accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'userable_type' => 'App\Models\Subscriber',
        ]);

        $subscriber = Subscriber::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'address' => $request->address,
            'membership_date' => now(),
            'account_status' => 'pending',
        ]);

        $user->userable_id = $subscriber->id;
        $user->save();
        $user->assignRole('Member');

        $adminUsers = User::role(['Admin', 'Super Admin'])->get();
        foreach ($adminUsers as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'new_user',
                'title' => 'مستخدم جديد',
                'message' => 'تسجيل مستخدم جديد: ' . $subscriber->name,
                'data' => ['subscriber_id' => $subscriber->id],
            ]);
        }

        return redirect()->route('login')
            ->with('success', 'تم إنشاء حسابك بنجاح! حسابك قيد المراجعة وسيتم إعلامك عند التفعيل.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')
            ->with('success', 'تم تسجيل الخروج بنجاح');
    }
}
