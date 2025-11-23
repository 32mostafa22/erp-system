<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:reception,admin')->except(['search', 'show']);
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'birth_date' => 'nullable|date',
            'age' => 'nullable|integer|min:0|max:150',
            'mobile' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'national_id' => 'nullable|string|unique:patients,national_id',
            'medical_notes' => 'nullable|string',
        ]);

        // إنشاء Patient ID فريد
        $patientId = 'PAT-' . date('Y') . '-' . strtoupper(Str::random(6));
        
        // التحقق من التكرار
        while (Patient::where('patient_id', $patientId)->exists()) {
            $patientId = 'PAT-' . date('Y') . '-' . strtoupper(Str::random(6));
        }

        $validated['patient_id'] = $patientId;

        // حساب العمر من تاريخ الميلاد إذا لم يتم إدخاله
        if ($request->birth_date && !$request->age) {
            $validated['age'] = now()->diffInYears($request->birth_date);
        }

        $patient = Patient::create($validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'تم تسجيل المريض بنجاح. رقم المريض: ' . $patient->patient_id);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $patients = collect();

        if ($query) {
            $patients = Patient::where('full_name', 'like', "%{$query}%")
                ->orWhere('patient_id', 'like', "%{$query}%")
                ->orWhere('mobile', 'like', "%{$query}%")
                ->orWhere('national_id', 'like', "%{$query}%")
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('patients.search', compact('patients', 'query'));
    }

    public function show(Patient $patient)
    {
        $patient->load('labOrders');
        return view('patients.show', compact('patient'));
    }

    public function duplicateCheck(Request $request)
    {
        $nationalId = $request->get('national_id');
        $mobile = $request->get('mobile');

        $duplicate = null;

        if ($nationalId) {
            $duplicate = Patient::where('national_id', $nationalId)->first();
        }

        if (!$duplicate && $mobile) {
            $duplicate = Patient::where('mobile', $mobile)->first();
        }

        return response()->json([
            'exists' => $duplicate !== null,
            'patient' => $duplicate ? [
                'patient_id' => $duplicate->patient_id,
                'full_name' => $duplicate->full_name,
                'mobile' => $duplicate->mobile,
            ] : null,
        ]);
    }
}

