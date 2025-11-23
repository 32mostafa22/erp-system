<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\InventoryWarning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        
        // إحصائيات اليوم
        $todayPatients = Patient::whereDate('created_at', $today)->count();
        
        $newOrders = LabOrder::where('status', 'pending')
            ->whereDate('created_at', $today)
            ->count();
        
        $inProgressOrders = LabOrder::whereIn('status', ['sample_received', 'in_progress'])
            ->whereDate('updated_at', $today)
            ->count();
        
        $readyToPrint = LabOrder::where('status', 'validated')
            ->whereDate('updated_at', $today)
            ->count();
        
        // تحذيرات المخزون
        $inventoryWarnings = InventoryWarning::where('is_resolved', false)
            ->orderBy('warning_level', 'desc')
            ->limit(5)
            ->get();
        
        // إحصائيات إضافية
        $totalOrders = LabOrder::whereDate('created_at', $today)->count();
        $completedOrders = LabOrder::where('status', 'completed')
            ->whereDate('updated_at', $today)
            ->count();

        return view('dashboard.index', compact(
            'todayPatients',
            'newOrders',
            'inProgressOrders',
            'readyToPrint',
            'inventoryWarnings',
            'totalOrders',
            'completedOrders'
        ));
    }
}

