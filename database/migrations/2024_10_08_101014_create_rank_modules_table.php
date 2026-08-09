<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rank_modules', function (Blueprint $table) {
            $table->id();
            // Store multiple marshal ids as JSON
            $table->json('rank_marshal_ids'); // Changed from 'rank_marshal_id'
            $table->string('rank_name')->nullable();
            $table->string('location_address')->nullable();
            $table->string('location_link')->nullable();
            $table->double('rank_vehicle_capacity')->nullable();
            $table->double('rank_passenger_capacity')->nullable();
            $table->string('routes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rank_modules');
    }
};
