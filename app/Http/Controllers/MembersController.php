<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MembersController extends Controller
{
    /**
     * Display members management page
     */
    public function index(Request $request)
    {
        // Get all users except Admin roles
        $query = User::with('userable')
            ->whereDoesntHave('roles', function ($q) {
                $q->whereIn('name', ['Admin', 'Super Admin']);
            });

        // Apply filters if provided
        if ($request->filled('status')) {
            $query->whereHas('userable', function ($q) use ($request) {
                $q->where('account_status', $request->status);
            });
        }

        if ($request->filled('plan')) {
            $query->whereHas('userable.userSubscriptions', function ($q) use ($request) {
                $q->where('subscription_plan_id', $request->plan);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('userable', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20);

        // Get statistics
        $totalUsers = User::whereDoesntHave('roles', function ($q) {
            $q->whereIn('name', ['Admin', 'Super Admin']);
        })->count();

        $activeUsers = User::whereDoesntHave('roles', function ($q) {
            $q->whereIn('name', ['Admin', 'Super Admin']);
        })->whereHas('userable', function ($q) {
            $q->where('account_status', 'active');
        })->count();

        $pendingUsers = User::whereDoesntHave('roles', function ($q) {
            $q->whereIn('name', ['Admin', 'Super Admin']);
        })->whereHas('userable', function ($q) {
            $q->where('account_status', 'pending');
        })->count();

        $suspendedUsers = User::whereDoesntHave('roles', function ($q) {
            $q->whereIn('name', ['Admin', 'Super Admin']);
        })->whereHas('userable', function ($q) {
            $q->where('account_status', 'suspended');
        })->count();

        return view('admin.members-management', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'pendingUsers',
            'suspendedUsers'
        ));
    }

    /**
     * Login as a specific user
     */
    public function loginAsUser($userId)
    {
        $user = User::findOrFail($userId);
        
        // Check if user is not an admin
        if ($user->hasRole(['Admin', 'Super Admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تسجيل الدخول كحساب إداري'
            ]);
        }

        // Store the original admin ID in session
        session(['original_admin_id' => Auth::id()]);
        
        // Login as the target user
        Auth::login($user);
        
        // Update last login
        $user->update(['last_login_at' => now()]);
        
        return response()->json([
            'success' => true,
            'redirect' => route('account.dashboard')
        ]);
    }

    /**
     * Change user password
     */
    public function changeUserPassword(Request $request, $userId)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($userId);
        
        // Check if user is not an admin
        if ($user->hasRole(['Admin', 'Super Admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تغيير كلمة مرور حساب إداري'
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تغيير كلمة المرور بنجاح'
        ]);
    }

    /**
     * Change user subscription plan
     */
    public function changeUserSubscription(Request $request, $userId)
    {
        $request->validate([
            'subscription_plan_id' => 'required|integer|in:1,2,3',
        ]);

        $user = User::findOrFail($userId);
        
        // Check if user is not an admin
        if ($user->hasRole(['Admin', 'Super Admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تغيير اشتراك حساب إداري'
            ]);
        }

        $user->update([
            'subscription_plan_id' => $request->subscription_plan_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تغيير خطة الاشتراك بنجاح'
        ]);
    }

    /**
     * Toggle user status
     */
    public function toggleUserStatus(Request $request, $userId)
    {
        $request->validate([
            'status' => 'required|in:active,suspended',
        ]);

        $user = User::findOrFail($userId);
        
        // Check if user is not an admin
        if ($user->hasRole(['Admin', 'Super Admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تغيير حالة حساب إداري'
            ]);
        }

        $user->update([
            'account_status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تغيير حالة المستخدم بنجاح'
        ]);
    }

    /**
     * Return to admin account (after login as user)
     */
    public function returnToAdmin()
    {
        $originalAdminId = session('original_admin_id');
        
        if ($originalAdminId) {
            $admin = User::findOrFail($originalAdminId);
            Auth::login($admin);
            session()->forget('original_admin_id');
            
            return redirect()->route('account.dashboard');
        }
        
        return redirect()->route('login');
    }
}
