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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->nullable();
            $table->string('dashboard')->default('no');
            $table->string('user_list')->default('no');
            $table->string('employee')->default('no');
            $table->string('association')->default('no');
            $table->string('owner')->default('no');
            $table->string('vehicles')->default('no');
            $table->string('route_modules')->default('no');
            $table->string('rank_modules')->default('no');
            $table->string('fee_type')->default('no');
            $table->string('association_fee_list')->default('no');
            $table->string('provinces_and_cities')->default('no');
            $table->string('user_avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
