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
        Schema::table('tenants', function (Blueprint $table) {
            $table->unsignedTinyInteger('billing_generate_day')->default(30)->after('status');
            $table->unsignedTinyInteger('billing_due_day')->default(30)->after('billing_generate_day');
            $table->string('bank_name')->nullable()->after('billing_due_day');
            $table->string('bank_account_name')->nullable()->after('bank_name');
            $table->string('bank_account_number')->nullable()->after('bank_account_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'billing_generate_day',
                'billing_due_day',
                'bank_name',
                'bank_account_name',
                'bank_account_number',
            ]);
        });
    }
};
