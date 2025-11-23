<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_warnings', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('item_type')->comment('كواشف، أنابيب، إلخ');
            $table->integer('current_quantity');
            $table->integer('minimum_quantity');
            $table->enum('warning_level', ['low', 'critical'])->default('low');
            $table->boolean('is_resolved')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_warnings');
    }
};

