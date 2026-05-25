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
        Schema::create('room_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_id')
                ->constrained('rooms')
                ->cascadeOnDelete();

            /**
             * REFER KE main_db.users.id
             */
            $table->unsignedBigInteger('user_id');
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->text('checkout_note')->nullable();
            $table->enum('status', [
                'active',
                'inactive'
            ])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_user');
    }
};
