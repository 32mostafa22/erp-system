<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Models\LabOrderTest;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Company;
use App\Models\Test;
use App\Models\TestCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LabOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:reception,admin')->except(['show', 'index']);
    }

    public function index()
    {
        $orders = LabOrder::with(['patient', 'doctor', 'company'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('lab_orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $patientId = $request->get('patient_id');
        $patient = $patientId ? Patient::find($patientId) : null;

        $doctors = Doctor::where('is_active', true)->get();
        $companies = Company::where('is_active', true)->get();
        $categories = TestCategory::with('activeTests')->where('is_active', true)->orderBy('sort_order')->get();

        return view('lab_orders.create', compact('patient', 'doctors', 'companies', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'company_id' => 'nullable|exists:companies,id',
            'tests' => 'required|array|min:1',
            'tests.*' => 'exists:tests,id',
            'payment_method' => 'required|in:cash,visa,company,doctor_credit',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $labOrder = LabOrder::create([
                'patient_id' => $validated['patient_id'],
                'doctor_id' => $validated['doctor_id'] ?? null,
                'company_id' => $validated['company_id'] ?? null,
                'created_by' => auth()->id(),
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            $subtotal = 0;
            $selectedTests = Test::whereIn('id', $validated['tests'])->get();

            foreach ($selectedTests as $test) {
                LabOrderTest::create([
                    'lab_order_id' => $labOrder->id,
                    'test_id' => $test->id,
                    'price' => $test->price,
                    'status' => 'pending',
                ]);
                $subtotal += $test->price;
            }

            // حساب الخصومات
            $doctorDiscount = 0;
            $companyDiscount = 0;

            if ($labOrder->doctor && $labOrder->doctor->commission_percentage > 0) {
                $doctorDiscount = ($subtotal * $labOrder->doctor->commission_percentage) / 100;
            }

            if ($labOrder->company && $labOrder->company->discount_percentage > 0) {
                $companyDiscount = ($subtotal * $labOrder->company->discount_percentage) / 100;
            }

            $total = $subtotal - $doctorDiscount - $companyDiscount;

            $labOrder->update([
                'subtotal' => $subtotal,
                'doctor_discount' => $doctorDiscount,
                'company_discount' => $companyDiscount,
                'total' => $total,
            ]);

            DB::commit();

            // Check if print invoice is requested
            if ($request->filled('print_invoice') && $request->print_invoice == '1') {
                return redirect()->route('lab-orders.print-invoice', $labOrder)
                    ->with('success', 'تم إنشاء الطلب بنجاح. رقم الطلب: ' . $labOrder->order_number);
            }

            return redirect()->route('lab-orders.show', $labOrder)
                ->with('success', 'تم إنشاء الطلب بنجاح. رقم الطلب: ' . $labOrder->order_number);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'حدث خطأ أثناء إنشاء الطلب: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'doctor', 'company', 'tests.test', 'samples', 'results']);
        return view('lab_orders.show', compact('labOrder'));
    }

    public function printInvoice(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'doctor', 'company', 'tests.test']);
        return view('lab_orders.invoice', compact('labOrder'));
    }
}

