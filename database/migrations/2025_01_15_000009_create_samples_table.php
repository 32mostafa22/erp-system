<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('samples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('lab_order_test_id')->constrained('lab_order_tests')->onDelete('cascade');
            $table->string('barcode')->unique();
            $table->enum('sample_type', ['EDTA', 'Serum', 'Urine', 'Stool', 'Other']);
            $table->enum('status', ['pending', 'received', 'rejected'])->default('pending');
            $table->foreignId('received_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('received_at')->nullable();
            $table->boolean('fasting_verified')->default(false);
            $table->text('fasting_warning')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('samples');
    }
};

