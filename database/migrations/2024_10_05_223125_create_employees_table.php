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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            // $table->unsignedBigInteger('user_id');
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('known_as')->nullable();
            $table->string('id_number')->unique();
            $table->string('primary_phone');
            $table->string('secondary_phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('next_of_kin')->nullable();
            $table->string('next_of_kin_phone')->nullable();

            // License information for drivers
            $table->string('license_number')->nullable();
            $table->date('license_first_issue')->nullable();
            $table->string('license_code')->nullable();
            $table->date('license_expiry')->nullable();
            $table->date('pdpr_first_issue')->nullable();
            $table->date('pdpr_expiry')->nullable();

            // Employment status and other details
            $table->enum('role', ['driver', 'driver_assistant', 'rank_marshal', 'route_patrol', 'hlokomela'])->default('driver');  // Employee role
            $table->enum('status', ['active', 'inactive'])->default('active');  // Employment status

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
