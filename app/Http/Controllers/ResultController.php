<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Models\LabOrderTest;
use App\Models\TestResult;
use App\Models\Test;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:technician,admin');
    }

    public function entry()
    {
        $orders = LabOrder::whereIn('status', ['sample_received', 'in_progress'])
            ->with(['patient', 'tests.test'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('results.entry', compact('orders'));
    }

    public function entryOrder(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'tests.test', 'results']);
        return view('results.entry-form', compact('labOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lab_order_id' => 'required|exists:lab_orders,id',
            'results' => 'required|array',
            'results.*.lab_order_test_id' => 'required|exists:lab_order_tests,id',
            'results.*.result_value' => 'required|string',
            'results.*.unit' => 'nullable|string',
            'results.*.normal_range' => 'nullable|string',
            'results.*.flag' => 'nullable|in:normal,high,low,critical',
            'results.*.notes' => 'nullable|string',
        ]);

        foreach ($validated['results'] as $resultData) {
            $test = LabOrderTest::find($resultData['lab_order_test_id'])->test;
            
            // حساب Flag تلقائياً
            $flag = $this->calculateFlag($resultData['result_value'], $test->normal_range);

            TestResult::updateOrCreate(
                [
                    'lab_order_id' => $validated['lab_order_id'],
                    'lab_order_test_id' => $resultData['lab_order_test_id'],
                ],
                [
                    'result_value' => $resultData['result_value'],
                    'unit' => $resultData['unit'] ?? $test->unit,
                    'normal_range' => $resultData['normal_range'] ?? $test->normal_range,
                    'flag' => $resultData['flag'] ?? $flag,
                    'notes' => $resultData['notes'] ?? null,
                    'entered_by' => auth()->id(),
                    'entered_at' => now(),
                ]
            );

            LabOrderTest::find($resultData['lab_order_test_id'])->update(['status' => 'completed']);
        }

        LabOrder::find($validated['lab_order_id'])->update(['status' => 'completed']);

        return redirect()->route('results.entry')
            ->with('success', 'تم حفظ النتائج بنجاح');
    }

    private function calculateFlag($value, $normalRange)
    {
        if (empty($normalRange) || empty($value)) {
            return 'normal';
        }

        $numericValue = (float) $value;
        
        // معالجة المدى الطبيعي (مثال: "70-99" أو "< 140" أو "LDL < 100")
        $normalRange = trim($normalRange);
        
        // حالة المدى العادي (مثال: "70-99" أو "70 – 99")
        if (preg_match('/(\d+(?:\.\d+)?)\s*[-–]\s*(\d+(?:\.\d+)?)/', $normalRange, $matches)) {
            $min = (float) $matches[1];
            $max = (float) $matches[2];
            
            if ($numericValue < $min) {
                return ($numericValue < $min * 0.5) ? 'critical' : 'low';
            } elseif ($numericValue > $max) {
                return ($numericValue > $max * 2) ? 'critical' : 'high';
            }
            return 'normal';
        }
        
        // حالة أقل من (مثال: "< 140")
        if (preg_match('/<\s*(\d+(?:\.\d+)?)/', $normalRange, $matches)) {
            $max = (float) $matches[1];
            if ($numericValue > $max) {
                return ($numericValue > $max * 1.5) ? 'critical' : 'high';
            }
            return 'normal';
        }
        
        // حالة أكبر من (مثال: "> 40")
        if (preg_match('/>\s*(\d+(?:\.\d+)?)/', $normalRange, $matches)) {
            $min = (float) $matches[1];
            if ($numericValue < $min) {
                return ($numericValue < $min * 0.5) ? 'critical' : 'low';
            }
            return 'normal';
        }
        
        return 'normal';
    }
}

