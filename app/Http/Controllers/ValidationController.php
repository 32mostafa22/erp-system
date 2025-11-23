<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Models\ResultValidation;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:doctor,admin');
    }

    public function index()
    {
        $orders = LabOrder::where('status', 'completed')
            ->with(['patient', 'doctor', 'results', 'validation'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('validations.index', compact('orders'));
    }

    public function show(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'doctor', 'tests.test', 'results']);
        return view('validations.show', compact('labOrder'));
    }

    public function approve(LabOrder $labOrder, Request $request)
    {
        $validated = $request->validate([
            'medical_notes' => 'nullable|string',
        ]);

        ResultValidation::updateOrCreate(
            ['lab_order_id' => $labOrder->id],
            [
                'doctor_id' => $labOrder->doctor_id ?? auth()->user()->id,
                'status' => 'approved',
                'medical_notes' => $validated['medical_notes'] ?? null,
                'validated_by' => auth()->id(),
                'validated_at' => now(),
            ]
        );

        $labOrder->update(['status' => 'validated']);

        return redirect()->route('validations.index')
            ->with('success', 'تم اعتماد النتائج بنجاح');
    }

    public function sendBack(LabOrder $labOrder, Request $request)
    {
        $validated = $request->validate([
            'medical_notes' => 'required|string',
        ]);

        ResultValidation::updateOrCreate(
            ['lab_order_id' => $labOrder->id],
            [
                'doctor_id' => $labOrder->doctor_id ?? auth()->user()->id,
                'status' => 'sent_back',
                'medical_notes' => $validated['medical_notes'],
                'validated_by' => auth()->id(),
                'validated_at' => now(),
            ]
        );

        $labOrder->update(['status' => 'in_progress']);

        return redirect()->route('validations.index')
            ->with('success', 'تم إرجاع النتائج للتعديل');
    }
}

