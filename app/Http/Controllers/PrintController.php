<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PrintController extends Controller
{
    public function printResults(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'doctor', 'company', 'tests.test', 'results']);
        return view('prints.results', compact('labOrder'));
    }

    public function generatePDF(LabOrder $labOrder)
    {
        if (!class_exists('Barryvdh\DomPDF\Facade\Pdf')) {
            return redirect()->back()
                ->with('error', 'مكتبة PDF غير مثبتة. يرجى تشغيل: composer require barryvdh/laravel-dompdf ثم composer install');
        }

        try {
            $labOrder->load(['patient', 'doctor', 'company', 'tests.test', 'results', 'validation']);
            $pdf = Pdf::loadView('prints.results', compact('labOrder'));
            $pdf->setOption('enable-local-file-access', true);
            $pdf->setOption('isHtml5ParserEnabled', true);
            $pdf->setOption('isRemoteEnabled', true);
            $pdf->setPaper('a4', 'portrait');
            return $pdf->download('results-' . $labOrder->order_number . '.pdf');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ في إنشاء PDF: ' . $e->getMessage());
        }
    }
}

