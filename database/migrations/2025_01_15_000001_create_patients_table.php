<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_id')->unique()->comment('Patient ID فريد');
            $table->string('full_name');
            $table->enum('gender', ['male', 'female'])->default('male');
            $table->date('birth_date')->nullable();
            $table->integer('age')->nullable();
            $table->string('mobile')->nullable();
            $table->text('address')->nullable();
            $table->string('national_id')->unique()->nullable();
            $table->text('medical_notes')->nullable()->comment('حساسية، أمراض مزمنة، أدوية حالية');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};

