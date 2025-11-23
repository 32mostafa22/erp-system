<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            // إعدادات الطباعة
            'print_header' => Setting::get('print_header', 'معمل التحاليل الطبية'),
            'print_footer' => Setting::get('print_footer', 'شكراً لزيارتكم'),
            'print_logo' => Setting::get('print_logo', ''),
            'print_margin_top' => Setting::get('print_margin_top', '20'),
            'print_margin_bottom' => Setting::get('print_margin_bottom', '20'),
            'print_margin_left' => Setting::get('print_margin_left', '15'),
            'print_margin_right' => Setting::get('print_margin_right', '15'),
            'print_font_size' => Setting::get('print_font_size', '12'),
            'print_show_qr' => Setting::get('print_show_qr', true),
            
            // إعدادات الباركود
            'barcode_type' => Setting::get('barcode_type', 'CODE128'),
            'barcode_width' => Setting::get('barcode_width', '2'),
            'barcode_height' => Setting::get('barcode_height', '50'),
            'barcode_show_text' => Setting::get('barcode_show_text', true),
            'barcode_text_position' => Setting::get('barcode_text_position', 'bottom'),
        ];

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            // إعدادات الطباعة
            'print_header' => 'nullable|string|max:255',
            'print_footer' => 'nullable|string|max:255',
            'print_logo' => 'nullable|string|max:255',
            'print_margin_top' => 'nullable|numeric|min:0|max:100',
            'print_margin_bottom' => 'nullable|numeric|min:0|max:100',
            'print_margin_left' => 'nullable|numeric|min:0|max:100',
            'print_margin_right' => 'nullable|numeric|min:0|max:100',
            'print_font_size' => 'nullable|numeric|min:8|max:24',
            'print_show_qr' => 'nullable|boolean',
            
            // إعدادات الباركود
            'barcode_type' => 'nullable|in:CODE128,CODE39,EAN13,QR',
            'barcode_width' => 'nullable|numeric|min:1|max:10',
            'barcode_height' => 'nullable|numeric|min:20|max:200',
            'barcode_show_text' => 'nullable|boolean',
            'barcode_text_position' => 'nullable|in:top,bottom,none',
        ]);

        // حفظ إعدادات الطباعة
        Setting::set('print_header', $validated['print_header'] ?? '', 'string', 'print');
        Setting::set('print_footer', $validated['print_footer'] ?? '', 'string', 'print');
        Setting::set('print_logo', $validated['print_logo'] ?? '', 'string', 'print');
        Setting::set('print_margin_top', $validated['print_margin_top'] ?? '20', 'number', 'print');
        Setting::set('print_margin_bottom', $validated['print_margin_bottom'] ?? '20', 'number', 'print');
        Setting::set('print_margin_left', $validated['print_margin_left'] ?? '15', 'number', 'print');
        Setting::set('print_margin_right', $validated['print_margin_right'] ?? '15', 'number', 'print');
        Setting::set('print_font_size', $validated['print_font_size'] ?? '12', 'number', 'print');
        Setting::set('print_show_qr', $request->has('print_show_qr'), 'boolean', 'print');
        
        // حفظ إعدادات الباركود
        Setting::set('barcode_type', $validated['barcode_type'] ?? 'CODE128', 'string', 'barcode');
        Setting::set('barcode_width', $validated['barcode_width'] ?? '2', 'number', 'barcode');
        Setting::set('barcode_height', $validated['barcode_height'] ?? '50', 'number', 'barcode');
        Setting::set('barcode_show_text', $request->has('barcode_show_text'), 'boolean', 'barcode');
        Setting::set('barcode_text_position', $validated['barcode_text_position'] ?? 'bottom', 'string', 'barcode');
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}

