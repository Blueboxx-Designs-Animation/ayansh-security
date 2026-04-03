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
        Schema::create('employee_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('employee_number')->nullable();
            $table->string('post_applied_for')->nullable();
            $table->foreignId('client_id')->nullable()->constrained('clients');
            
            // Personal & Family
            $table->string('father_husband_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->integer('mother_age')->nullable();
            $table->string('nominee_name')->nullable();
            $table->string('nominee_relation')->nullable();
            $table->json('children_details')->nullable(); // son/daughter name and age
            
            $table->date('dob')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('education')->nullable();
            $table->string('total_experience')->nullable();
            
            $table->string('aadhar_no')->nullable();
            $table->string('pan_card_no')->nullable();
            $table->string('election_card_no')->nullable();
            $table->string('driving_licence_no')->nullable();
            
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            
            // Bank & Address
            $table->string('pf_uan_no')->nullable();
            $table->text('permanent_address')->nullable();
            $table->text('present_address')->nullable();
            $table->string('emergency_contact')->nullable();
            
            // Work History
            $table->json('work_experience')->nullable(); // org, designation, period (from/to), salary, reason
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_profiles');
    }
};
