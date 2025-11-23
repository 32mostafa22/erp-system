<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Models\LabOrderTest;
use App\Models\Sample;
use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SampleController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:technician,admin');
    }

    public function receive()
    {
        return view('samples.receive');
    }

    public function scan(Request $request)
    {
        $barcode = $request->get('barcode');
        $orderNumber = $request->get('order_number');

        $labOrder = null;
        if ($barcode) {
            $sample = Sample::where('barcode', $barcode)->first();
            if ($sample) {
                $labOrder = $sample->labOrder;
            }
        } elseif ($orderNumber) {
            $labOrder = LabOrder::where('order_number', $orderNumber)->first();
        }

        if (!$labOrder) {
            return response()->json(['error' => 'لم يتم العثور على الطلب'], 404);
        }

        $labOrder->load(['patient', 'tests.test']);

        return response()->json(['labOrder' => $labOrder]);
    }

    public function confirm(LabOrderTest $labOrderTest, Request $request)
    {
        $validated = $request->validate([
            'fasting_verified' => 'boolean',
            'fasting_warning' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // إنشاء Sample إذا لم يكن موجوداً
        $sample = Sample::firstOrCreate(
            ['lab_order_test_id' => $labOrderTest->id],
            [
                'lab_order_id' => $labOrderTest->lab_order_id,
                'barcode' => $labOrderTest->labOrder->order_number . '-' . $labOrderTest->id,
                'sample_type' => $labOrderTest->test->sample_type,
                'status' => 'pending',
            ]
        );

        $sample->update([
            'status' => 'received',
            'received_by' => auth()->id(),
            'received_at' => now(),
            'fasting_verified' => $validated['fasting_verified'] ?? false,
            'fasting_warning' => $validated['fasting_warning'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        $labOrderTest->update(['status' => 'sample_received']);

        return response()->json(['success' => true, 'message' => 'تم استلام العينة بنجاح']);
    }
}

