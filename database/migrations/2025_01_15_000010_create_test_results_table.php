<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('lab_order_test_id')->constrained('lab_order_tests')->onDelete('cascade');
            $table->foreignId('sample_id')->nullable()->constrained()->onDelete('set null');
            $table->string('result_value')->nullable();
            $table->string('unit')->nullable();
            $table->string('normal_range')->nullable();
            $table->enum('flag', ['normal', 'high', 'low', 'critical'])->default('normal');
            $table->text('notes')->nullable();
            $table->foreignId('entered_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('entered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_results');
    }
};

