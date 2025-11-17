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
      Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id')->nullable();
    $table->string('session_id')->nullable();
    $table->string('name');
    $table->string('email');
    $table->string('phone')->nullable();
    $table->string('billing_address');
    $table->string('shipping_address')->nullable();
    $table->string('city')->nullable();
    $table->string('state')->nullable();
    $table->string('zip_code')->nullable();
    $table->decimal('total', 10, 2);
    $table->string('payment_method');
    $table->enum('payment_status', ['pending', 'paid'])->default('pending');
    $table->enum('status', ['placed', 'shipped', 'delivered', 'cancelled'])->default('placed');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
