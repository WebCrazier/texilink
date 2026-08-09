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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('association_id');
            $table->foreign('association_id')->references('id')->on('associations')->onDelete('cascade');

            // Foreign key to owners table
            $table->unsignedBigInteger('owner_id');
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');

            // Vehicle-specific fields
            $table->string('vehicle_id')->nullable();
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->string('color')->nullable();
            $table->string('number_plate')->nullable();
            $table->string('vin_number')->nullable();
            $table->string('engine_number')->nullable();
            $table->date('license_disc_expiry')->nullable();
            $table->date('operator_license_expiry')->nullable();
            $table->string('linked_associations')->nullable();
            $table->string('problem_description')->nullable(); // New field for problem description
            $table->string('vehicle_payment')->nullable();
            $table->enum('status', ['in_service', 'out_of_service'])->default('in_service');
            $table->timestamp('status_changed_at')->nullable();
            $table->integer('year_model')->nullable();
            $table->integer('carry_load_capacity')->nullable();
            $table->enum('fuel_type', ['Petrol', 'Diesel'])->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
