<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscriptionPlanController extends Controller
{
    /**
     * Display a listing of subscription plans.
     */
    public function index()
    {
        $plans = SubscriptionPlan::orderBy('created_at', 'desc')->get();
        return view('admin.subscription-plans', compact('plans'));
    }

    /**
     * Store a newly created subscription plan.
     */
    public function store(Request $request)
    {
        // Convert empty fields to null before validation
        $data = $request->all();
        if (isset($data['session_count']) && $data['session_count'] === '') {
            $data['session_count'] = null;
        }
        $request->merge($data);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_type' => 'required|in:months,years,sessions',
            'session_count' => 'nullable|integer|min:0',
            'includes_personal_training' => 'nullable|boolean',
            'includes_group_classes' => 'nullable|boolean',
            'includes_spa_access' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'is_popular' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $errors),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $plan = SubscriptionPlan::create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'duration' => '1',
                'duration_type' => $request->duration_type,
                'session_count' => $request->session_count ?: null,
                'includes_personal_training' => $request->boolean('includes_personal_training'),
                'includes_group_classes' => $request->boolean('includes_group_classes'),
                'includes_spa_access' => $request->boolean('includes_spa_access'),
                'is_active' => $request->boolean('is_active'),
                'is_popular' => $request->boolean('is_popular'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة الخطة بنجاح',
                'plan' => $plan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إضافة الخطة: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified subscription plan.
     */
    public function edit($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);
        
        return response()->json($plan);
    }

    /**
     * Update the specified subscription plan.
     */
    public function update(Request $request, $id)
    {
        $data = $request->all();
        if (isset($data['session_count']) && $data['session_count'] === '') {
            $data['session_count'] = null;
        }
        $request->merge($data);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_type' => 'required|in:months,years,sessions',
            'session_count' => 'nullable|integer|min:0',
            'includes_personal_training' => 'nullable|boolean',
            'includes_group_classes' => 'nullable|boolean',
            'includes_spa_access' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'is_popular' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $errors),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $plan = SubscriptionPlan::findOrFail($id);
            
            $plan->update([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'duration' => '1',
                'duration_type' => $request->duration_type,
                'session_count' => $request->session_count ?: null,
                'includes_personal_training' => $request->boolean('includes_personal_training'),
                'includes_group_classes' => $request->boolean('includes_group_classes'),
                'includes_spa_access' => $request->boolean('includes_spa_access'),
                'is_active' => $request->boolean('is_active'),
                'is_popular' => $request->boolean('is_popular'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الخطة بنجاح',
                'plan' => $plan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تحديث الخطة: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified subscription plan.
     */
    public function destroy($id)
    {
        try {
            $plan = SubscriptionPlan::findOrFail($id);
            
            // Check if plan has active subscriptions
            if ($plan->userSubscriptions()->where('status', 'active')->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن حذف الخطة لوجود اشتراكات نشطة مرتبطة بها'
                ], 400);
            }
            
            $plan->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف الخطة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حذف الخطة: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle plan status (active/inactive).
     */
    public function toggleStatus($id)
    {
        try {
            $plan = SubscriptionPlan::findOrFail($id);
            $plan->is_active = !$plan->is_active;
            $plan->save();

            return response()->json([
                'success' => true,
                'message' => $plan->is_active ? 'تم تفعيل الخطة' : 'تم إلغاء تفعيل الخطة',
                'is_active' => $plan->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تحديث حالة الخطة: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle popular status.
     */
    public function togglePopular($id)
    {
        try {
            $plan = SubscriptionPlan::findOrFail($id);
            $plan->is_popular = !$plan->is_popular;
            $plan->save();

            return response()->json([
                'success' => true,
                'message' => $plan->is_popular ? 'تم تعيين الخطة كالأكثر شعبية' : 'تم إلغاء الخطة من الأكثر شعبية',
                'is_popular' => $plan->is_popular
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تحديث شعبية الخطة: ' . $e->getMessage()
            ], 500);
        }
    }
}
