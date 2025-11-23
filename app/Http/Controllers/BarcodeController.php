<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use Illuminate\Http\Request;

class BarcodeController extends Controller
{
    public function print(LabOrder $labOrder)
    {
        $labOrder->load(['tests.test']);
        return view('barcodes.print', compact('labOrder'));
    }
}

