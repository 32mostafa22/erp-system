@extends('layouts.app')

@section('title', 'الإعدادات')

@section('content')
@if(session('success'))
    <div class="alert alert-success" style="margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">إعدادات النظام</h2>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="card-body">
        @csrf

        <!-- إعدادات الطباعة -->
        <div class="card" style="margin-bottom: 30px; border: 1px solid #ddd;">
            <div class="card-header" style="background: #f8f9fa; padding: 15px;">
                <h3 style="margin: 0; color: #495057;">إعدادات الطباعة</h3>
            </div>
            <div class="card-body" style="padding: 20px;">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="print_header">رأس الصفحة (Header)</label>
                        <input type="text" name="print_header" id="print_header" class="form-control" 
                               value="{{ $settings['print_header'] }}" placeholder="معمل التحاليل الطبية">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="print_footer">تذييل الصفحة (Footer)</label>
                        <input type="text" name="print_footer" id="print_footer" class="form-control" 
                               value="{{ $settings['print_footer'] }}" placeholder="شكراً لزيارتكم">
                    </div>
                </div>

                <div class="form-group">
                    <label for="print_logo">مسار الشعار (Logo Path)</label>
                    <input type="text" name="print_logo" id="print_logo" class="form-control" 
                           value="{{ $settings['print_logo'] }}" placeholder="/images/logo.png">
                    <small class="form-text text-muted">مسار الصورة النسبي من مجلد public</small>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="print_margin_top">الهامش العلوي (mm)</label>
                        <input type="number" name="print_margin_top" id="print_margin_top" class="form-control" 
                               value="{{ $settings['print_margin_top'] }}" min="0" max="100">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="print_margin_bottom">الهامش السفلي (mm)</label>
                        <input type="number" name="print_margin_bottom" id="print_margin_bottom" class="form-control" 
                               value="{{ $settings['print_margin_bottom'] }}" min="0" max="100">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="print_margin_left">الهامش الأيسر (mm)</label>
                        <input type="number" name="print_margin_left" id="print_margin_left" class="form-control" 
                               value="{{ $settings['print_margin_left'] }}" min="0" max="100">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="print_margin_right">الهامش الأيمن (mm)</label>
                        <input type="number" name="print_margin_right" id="print_margin_right" class="form-control" 
                               value="{{ $settings['print_margin_right'] }}" min="0" max="100">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="print_font_size">حجم الخط</label>
                        <input type="number" name="print_font_size" id="print_font_size" class="form-control" 
                               value="{{ $settings['print_font_size'] }}" min="8" max="24">
                    </div>
                    <div class="form-group col-md-6">
                        <label>
                            <input type="checkbox" name="print_show_qr" value="1" 
                                   {{ $settings['print_show_qr'] ? 'checked' : '' }}>
                            إظهار QR Code في الطباعة
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- إعدادات الباركود -->
        <div class="card" style="margin-bottom: 30px; border: 1px solid #ddd;">
            <div class="card-header" style="background: #f8f9fa; padding: 15px;">
                <h3 style="margin: 0; color: #495057;">إعدادات الباركود</h3>
            </div>
            <div class="card-body" style="padding: 20px;">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="barcode_type">نوع الباركود</label>
                        <select name="barcode_type" id="barcode_type" class="form-control">
                            <option value="CODE128" {{ $settings['barcode_type'] == 'CODE128' ? 'selected' : '' }}>CODE128</option>
                            <option value="CODE39" {{ $settings['barcode_type'] == 'CODE39' ? 'selected' : '' }}>CODE39</option>
                            <option value="EAN13" {{ $settings['barcode_type'] == 'EAN13' ? 'selected' : '' }}>EAN13</option>
                            <option value="QR" {{ $settings['barcode_type'] == 'QR' ? 'selected' : '' }}>QR Code</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="barcode_width">العرض</label>
                        <input type="number" name="barcode_width" id="barcode_width" class="form-control" 
                               value="{{ $settings['barcode_width'] }}" min="1" max="10">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="barcode_height">الارتفاع</label>
                        <input type="number" name="barcode_height" id="barcode_height" class="form-control" 
                               value="{{ $settings['barcode_height'] }}" min="20" max="200">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>
                            <input type="checkbox" name="barcode_show_text" value="1" 
                                   {{ $settings['barcode_show_text'] ? 'checked' : '' }}>
                            إظهار النص تحت الباركود
                        </label>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="barcode_text_position">موضع النص</label>
                        <select name="barcode_text_position" id="barcode_text_position" class="form-control">
                            <option value="top" {{ $settings['barcode_text_position'] == 'top' ? 'selected' : '' }}>أعلى</option>
                            <option value="bottom" {{ $settings['barcode_text_position'] == 'bottom' ? 'selected' : '' }}>أسفل</option>
                            <option value="none" {{ $settings['barcode_text_position'] == 'none' ? 'selected' : '' }}>إخفاء</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">حفظ الإعدادات</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection

