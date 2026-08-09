<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('association_fees', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('association_id');
            $table->foreign('association_id')->references('id')->on('associations')->onDelete('cascade');
            $table->unsignedBigInteger('fee_type_id');
            $table->foreign('fee_type_id')->references('id')->on('fee_types')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->enum('payment_frequency', ['daily', 'weekly', 'monthly']);
            $table->date('start_date');
            $table->date('last_generated_date')->nullable();
            $table->string('payment_status')->default('unpaid'); // Column for payment status
            $table->string('payment_method')->nullable(); // Column for payment method
            $table->timestamp('paid_at')->nullable(); // New column for payment date
            $table->timestamps(); // Timestamps for created_at and updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('association_fees');
    }
};
