<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiResponse;
use Illuminate\Http\Request;

class AiResponseController extends Controller
{
    public function index()
    {
        $responses = AiResponse::orderBy('sort_order')->get();
        return view('admin.ai-responses.index', compact('responses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'keywords' => 'required|string',
            'response' => 'required|string',
            'needs_admin' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        AiResponse::create([
            'keywords' => $request->keywords,
            'response' => $request->response,
            'needs_admin' => $request->boolean('needs_admin'),
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => true,
        ]);

        return response()->json(['success' => true, 'message' => 'تم إضافة الرد بنجاح']);
    }

    public function edit($id)
    {
        return response()->json(AiResponse::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $rule = AiResponse::findOrFail($id);

        $request->validate([
            'keywords' => 'required|string',
            'response' => 'required|string',
            'needs_admin' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $rule->update([
            'keywords' => $request->keywords,
            'response' => $request->response,
            'needs_admin' => $request->boolean('needs_admin'),
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return response()->json(['success' => true, 'message' => 'تم تحديث الرد بنجاح']);
    }

    public function destroy($id)
    {
        AiResponse::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'تم حذف الرد بنجاح']);
    }
}
