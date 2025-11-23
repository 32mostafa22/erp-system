<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_category_id')->constrained()->onDelete('cascade');
            $table->string('name_ar');
            $table->string('name_en')->nullable();
            $table->enum('sample_type', ['EDTA', 'Serum', 'Urine', 'Stool', 'Other'])->default('Serum');
            $table->boolean('requires_fasting')->default(false);
            $table->integer('fasting_hours')->nullable()->comment('عدد ساعات الصيام');
            $table->enum('preferred_time', ['morning', 'afternoon', 'anytime'])->default('anytime');
            $table->string('unit')->nullable()->comment('الوحدة');
            $table->string('normal_range')->nullable()->comment('المدى الطبيعي');
            $table->text('notes')->nullable()->comment('ملاحظات طبية');
            $table->decimal('price', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};

