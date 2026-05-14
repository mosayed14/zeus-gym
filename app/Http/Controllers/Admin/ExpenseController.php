<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('category')->latest()->paginate(20);
        $categories = ExpenseCategory::withCount('expenses')->get();
        $totalThisMonth = Expense::whereMonth('purchase_date', now()->month)
            ->whereYear('purchase_date', now()->year)
            ->sum('price');
        return view('admin.expenses.index', compact('expenses', 'categories', 'totalThisMonth'));
    }

    public function categories()
    {
        $categories = ExpenseCategory::withCount('expenses')->get();
        return view('admin.expenses.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        ExpenseCategory::create($validated);
        return redirect()->back()->with('success', 'تم إضافة التصنيف بنجاح');
    }

    public function destroyCategory(ExpenseCategory $expenseCategory)
    {
        if ($expenseCategory->expenses()->exists()) {
            return redirect()->back()->with('error', 'لا يمكن حذف تصنيف له مصروفات');
        }
        $expenseCategory->delete();
        return redirect()->back()->with('success', 'تم حذف التصنيف بنجاح');
    }

    public function create()
    {
        $categories = ExpenseCategory::all();
        return view('admin.expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|exists:expense_categories,id',
            'price' => 'required|numeric|min:0',
            'monthly_limit' => 'nullable|numeric|min:0',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // Check monthly limit if set
        if (!empty($validated['monthly_limit'])) {
            $monthSpent = Expense::where('product_name', $validated['product_name'])
                ->whereMonth('purchase_date', now()->month)
                ->whereYear('purchase_date', now()->year)
                ->sum('price');

            if (($monthSpent + $validated['price']) > $validated['monthly_limit']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "تجاوز الحد الأقصى الشهري لهذا المنتج ($validated[monthly_limit] ج.م) - تم صرف $monthSpent ج.م هذا الشهر");
            }
        }

        Expense::create($validated);
        return redirect()->route('admin.expenses.index')->with('success', 'تم إضافة المصروف بنجاح');
    }

    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::all();
        return view('admin.expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|exists:expense_categories,id',
            'price' => 'required|numeric|min:0',
            'monthly_limit' => 'nullable|numeric|min:0',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // Check monthly limit (exclude current expense)
        if (!empty($validated['monthly_limit'])) {
            $monthSpent = Expense::where('product_name', $validated['product_name'])
                ->where('id', '!=', $expense->id)
                ->whereMonth('purchase_date', now()->month)
                ->whereYear('purchase_date', now()->year)
                ->sum('price');

            if (($monthSpent + $validated['price']) > $validated['monthly_limit']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "تجاوز الحد الأقصى الشهري لهذا المنتج ($validated[monthly_limit] ج.م) - تم صرف $monthSpent ج.م هذا الشهر");
            }
        }

        $expense->update($validated);
        return redirect()->route('admin.expenses.index')->with('success', 'تم تحديث المصروف بنجاح');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('admin.expenses.index')->with('success', 'تم حذف المصروف بنجاح');
    }
}
