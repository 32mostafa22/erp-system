<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Test;
use App\Models\TestCategory;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        $tests = Test::with('category')->orderBy('name_ar')->paginate(20);
        $categories = TestCategory::all();
        return view('admin.tests.index', compact('tests', 'categories'));
    }

    public function create()
    {
        $categories = TestCategory::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.tests.create', compact('categories'));
    }

    public function edit(Test $test)
    {
        $categories = TestCategory::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.tests.edit', compact('test', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'test_category_id' => 'required|exists:test_categories,id',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'sample_type' => 'required|in:EDTA,Serum,Urine,Stool,Other',
            'requires_fasting' => 'boolean',
            'fasting_hours' => 'nullable|integer',
            'preferred_time' => 'required|in:morning,afternoon,anytime',
            'unit' => 'nullable|string',
            'normal_range' => 'nullable|string',
            'notes' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        Test::create($validated);

        return redirect()->route('admin.tests.index')
            ->with('success', 'تم إضافة التحليل بنجاح');
    }

    public function update(Request $request, Test $test)
    {
        $validated = $request->validate([
            'test_category_id' => 'required|exists:test_categories,id',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'sample_type' => 'required|in:EDTA,Serum,Urine,Stool,Other',
            'requires_fasting' => 'boolean',
            'fasting_hours' => 'nullable|integer',
            'preferred_time' => 'required|in:morning,afternoon,anytime',
            'unit' => 'nullable|string',
            'normal_range' => 'nullable|string',
            'notes' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $test->update($validated);

        return redirect()->route('admin.tests.index')
            ->with('success', 'تم تحديث التحليل بنجاح');
    }

    public function destroy(Test $test)
    {
        $test->delete();
        return redirect()->route('admin.tests.index')
            ->with('success', 'تم حذف التحليل بنجاح');
    }
}

