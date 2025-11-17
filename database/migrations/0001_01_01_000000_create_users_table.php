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

            // Ownership & Relation

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();

            // Basic Info
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('phone_country_code')->nullable(); // e.g., +91
            $table->string('phone')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('forgot_password_token')->nullable();
        
            // Profile Info
            $table->string('profile_photo')->nullable();
            $table->text('bio')->nullable();
            $table->string('gender')->nullable(); // male, female, other
            $table->date('dob')->nullable();

            // Location Info
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zipcode')->nullable();
            $table->string('country')->nullable();
            $table->string('timezone')->nullable(); // e.g., Asia/Kolkata

            // Role & Permissions
            $table->string('role')->default('user'); // Example: admin, user, manager
            $table->json('permissions')->nullable(); // JSON array of specific permissions

            // System & Auth Info
            $table->enum('status', ['active', 'inactive', 'banned'])->default('active');
            $table->timestamp('last_seen')->nullable(); // When user last accessed the system

            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
