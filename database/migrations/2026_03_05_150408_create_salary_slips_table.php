<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salary_slips', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('design'); // designation
            $table->string('site'); // location
            $table->decimal('fixed_salary', 10, 2);
            $table->integer('present_days');
            $table->decimal('gross_salary', 10, 2);
            
            // Deductions
            $table->decimal('loan_advance', 10, 2)->default(0);
            $table->decimal('penalties', 10, 2)->default(0);
            $table->decimal('uniform', 10, 2)->default(0);
            $table->decimal('rasan', 10, 2)->default(0);
            
            $table->decimal('total_deduction', 10, 2);
            $table->decimal('net_salary', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_slips');
    }
};
