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
        Schema::create('items', function (Blueprint $table) {
        $table->id();
            $table->unsignedBigInteger('location_id');
            $table->bigInteger('code'); // long integer
            $table->string('name');
            $table->string('sub_name')->nullable();
            $table->string('sku')->nullable();
            $table->string('ledger')->nullable();
            $table->string('dashboard')->nullable();
            $table->string('gl_code')->nullable();
            $table->string('location_code')->nullable();
            $table->string('department_code')->nullable();
            $table->string('kpis')->nullable();
            $table->enum('status', ['active', 'deactive'])->default('active');
            $table->timestamps();
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
