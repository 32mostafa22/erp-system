<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function daily()
    {
        $today = now()->startOfDay();
        
        $stats = [
            'total_orders' => LabOrder::whereDate('created_at', $today)->count(),
            'completed_orders' => LabOrder::where('status', 'completed')->whereDate('updated_at', $today)->count(),
            'total_revenue' => LabOrder::whereDate('created_at', $today)->sum('total'),
            'tests_by_category' => DB::table('lab_order_tests')
                ->join('tests', 'lab_order_tests.test_id', '=', 'tests.id')
                ->join('test_categories', 'tests.test_category_id', '=', 'test_categories.id')
                ->whereDate('lab_order_tests.created_at', $today)
                ->select('test_categories.name_ar', DB::raw('count(*) as count'))
                ->groupBy('test_categories.name_ar')
                ->get(),
        ];

        return view('reports.daily', compact('stats'));
    }

    public function monthly()
    {
        $month = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        
        $stats = [
            'total_orders' => LabOrder::whereBetween('created_at', [$month, $endOfMonth])->count(),
            'completed_orders' => LabOrder::where('status', 'completed')
                ->whereBetween('updated_at', [$month, $endOfMonth])
                ->count(),
            'total_revenue' => LabOrder::whereBetween('created_at', [$month, $endOfMonth])->sum('total'),
            'tests_by_category' => DB::table('lab_order_tests')
                ->join('tests', 'lab_order_tests.test_id', '=', 'tests.id')
                ->join('test_categories', 'tests.test_category_id', '=', 'test_categories.id')
                ->whereBetween('lab_order_tests.created_at', [$month, $endOfMonth])
                ->select('test_categories.name_ar', DB::raw('count(*) as count'))
                ->groupBy('test_categories.name_ar')
                ->get(),
        ];

        return view('reports.monthly', compact('stats'));
    }

    public function exportPDF(Request $request)
    {
        // Check if monthly report
        $isMonthly = $request->has('monthly') || $request->get('type') === 'monthly';
        
        if ($isMonthly) {
            $month = now()->startOfMonth();
            $endOfMonth = now()->endOfMonth();
            
            $stats = [
                'date' => now()->format('Y-m'),
                'type' => 'monthly',
                'total_orders' => LabOrder::whereBetween('created_at', [$month, $endOfMonth])->count(),
                'completed_orders' => LabOrder::where('status', 'completed')
                    ->whereBetween('updated_at', [$month, $endOfMonth])
                    ->count(),
                'total_revenue' => LabOrder::whereBetween('created_at', [$month, $endOfMonth])->sum('total'),
                'tests_by_category' => DB::table('lab_order_tests')
                    ->join('tests', 'lab_order_tests.test_id', '=', 'tests.id')
                    ->join('test_categories', 'tests.test_category_id', '=', 'test_categories.id')
                    ->whereBetween('lab_order_tests.created_at', [$month, $endOfMonth])
                    ->select('test_categories.name_ar', DB::raw('count(*) as count'))
                    ->groupBy('test_categories.name_ar')
                    ->get(),
            ];
            
            return view('reports.print-monthly', compact('stats'));
        } else {
            $today = now()->startOfDay();
            
            $stats = [
                'date' => now()->format('Y-m-d'),
                'type' => 'daily',
                'total_orders' => LabOrder::whereDate('created_at', $today)->count(),
                'completed_orders' => LabOrder::where('status', 'completed')->whereDate('updated_at', $today)->count(),
                'total_revenue' => LabOrder::whereDate('created_at', $today)->sum('total'),
                'tests_by_category' => DB::table('lab_order_tests')
                    ->join('tests', 'lab_order_tests.test_id', '=', 'tests.id')
                    ->join('test_categories', 'tests.test_category_id', '=', 'test_categories.id')
                    ->whereDate('lab_order_tests.created_at', $today)
                    ->select('test_categories.name_ar', DB::raw('count(*) as count'))
                    ->groupBy('test_categories.name_ar')
                    ->get(),
            ];
            
            return view('reports.print-daily', compact('stats'));
        }
    }

    public function exportExcel(Request $request)
    {
        // Check if Maatwebsite Excel is installed
        if (!class_exists(\Maatwebsite\Excel\Facades\Excel::class)) {
            return redirect()->back()
                ->with('error', 'مكتبة Excel غير مثبتة. يرجى تشغيل: composer require maatwebsite/excel');
        }

        // Check if monthly report
        $isMonthly = $request->has('monthly') || $request->get('type') === 'monthly';
        
        if ($isMonthly) {
            $month = now()->startOfMonth();
            $endOfMonth = now()->endOfMonth();
            
            $stats = [
                'date' => now()->format('Y-m'),
                'type' => 'monthly',
                'total_orders' => LabOrder::whereBetween('created_at', [$month, $endOfMonth])->count(),
                'completed_orders' => LabOrder::where('status', 'completed')
                    ->whereBetween('updated_at', [$month, $endOfMonth])
                    ->count(),
                'total_revenue' => LabOrder::whereBetween('created_at', [$month, $endOfMonth])->sum('total'),
                'tests_by_category' => DB::table('lab_order_tests')
                    ->join('tests', 'lab_order_tests.test_id', '=', 'tests.id')
                    ->join('test_categories', 'tests.test_category_id', '=', 'test_categories.id')
                    ->whereBetween('lab_order_tests.created_at', [$month, $endOfMonth])
                    ->select('test_categories.name_ar', DB::raw('count(*) as count'))
                    ->groupBy('test_categories.name_ar')
                    ->get(),
            ];
            
            $filename = 'monthly-report-' . now()->format('Y-m') . '.xlsx';
        } else {
            $today = now()->startOfDay();
            
            $stats = [
                'date' => now()->format('Y-m-d'),
                'type' => 'daily',
                'total_orders' => LabOrder::whereDate('created_at', $today)->count(),
                'completed_orders' => LabOrder::where('status', 'completed')->whereDate('updated_at', $today)->count(),
                'total_revenue' => LabOrder::whereDate('created_at', $today)->sum('total'),
                'tests_by_category' => DB::table('lab_order_tests')
                    ->join('tests', 'lab_order_tests.test_id', '=', 'tests.id')
                    ->join('test_categories', 'tests.test_category_id', '=', 'test_categories.id')
                    ->whereDate('lab_order_tests.created_at', $today)
                    ->select('test_categories.name_ar', DB::raw('count(*) as count'))
                    ->groupBy('test_categories.name_ar')
                    ->get(),
            ];
            
            $filename = 'daily-report-' . now()->format('Y-m-d') . '.xlsx';
        }

        try {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\DailyReportExport($stats), 
                $filename,
                \Maatwebsite\Excel\Excel::XLSX,
                [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ]
            );
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ في إنشاء Excel: ' . $e->getMessage());
        }
    }
}

