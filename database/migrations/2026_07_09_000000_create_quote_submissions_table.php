<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dev/local parity with database/sql/install.sql.
 * On cPanel (no terminal) run database/sql/install.sql via phpMyAdmin instead.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_submissions', function (Blueprint $table) {
            $table->id();
            $table->text('coverage')->nullable();
            $table->string('full_name')->nullable();
            $table->string('dob', 40)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 60)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('home_status', 60)->nullable();
            $table->string('best_time', 100)->nullable();
            $table->string('currently_insured', 20)->nullable();
            $table->string('current_carrier')->nullable();
            $table->text('drivers')->nullable();
            $table->text('vehicles')->nullable();
            $table->text('notes')->nullable();
            $table->string('declaration_path', 500)->nullable();
            $table->string('declaration_name')->nullable();
            $table->string('ip_address', 64)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_submissions');
    }
};
