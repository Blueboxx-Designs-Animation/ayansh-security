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
        Schema::table('deductions', function (Blueprint $table) {
            $table->string('unit')->nullable()->after('type');
            $table->string('payment_mode')->nullable()->after('amount'); // cash, online
            $table->string('online_id_type')->nullable()->after('payment_mode'); // mobile, upi
            $table->string('online_id_value')->nullable()->after('online_id_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deductions', function (Blueprint $table) {
            $table->dropColumn(['unit', 'payment_mode', 'online_id_type', 'online_id_value']);
        });
    }
};
