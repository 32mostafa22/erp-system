<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Company;
use App\Models\Payment;
use App\Models\LabOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountingController extends Controller
{
    public function doctorAccounts()
    {
        $doctors = Doctor::with(['labOrders', 'payments'])->where('is_active', true)->get();
        
        // حساب المبالغ لكل طبيب
        $doctors = $doctors->map(function ($doctor) {
            $totalOrders = $doctor->labOrders->sum('total');
            $commissionAmount = $totalOrders * ($doctor->commission_percentage / 100);
            $paidAmount = $doctor->payments->sum('amount');
            $remainingAmount = $commissionAmount - $paidAmount;
            
            $doctor->total_orders_count = $doctor->labOrders->count();
            $doctor->total_amount = $totalOrders;
            $doctor->commission_amount = $commissionAmount;
            $doctor->paid_amount = $paidAmount;
            $doctor->remaining_amount = $remainingAmount;
            
            return $doctor;
        });
        
        return view('accounting.doctors', compact('doctors'));
    }

    public function companyAccounts()
    {
        $companies = Company::with(['labOrders', 'payments'])->where('is_active', true)->get();
        
        // حساب المبالغ لكل شركة
        $companies = $companies->map(function ($company) {
            $totalInvoices = $company->labOrders->sum('total');
            $paidAmount = $company->payments->sum('amount');
            $remainingAmount = $totalInvoices - $paidAmount;
            
            $company->total_orders_count = $company->labOrders->count();
            $company->total_invoices = $totalInvoices;
            $company->paid_amount = $paidAmount;
            $company->remaining_amount = $remainingAmount;
            
            return $company;
        });
        
        return view('accounting.companies', compact('companies'));
    }

    public function payments()
    {
        $payments = Payment::with(['doctor', 'company', 'receiver'])
            ->orderBy('payment_date', 'desc')
            ->paginate(20);

        return view('accounting.payments', compact('payments'));
    }
}

