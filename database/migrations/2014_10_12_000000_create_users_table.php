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
            $table->text('profile')->nullable();
            $table->text('bioGraphy')->nullable();
            $table->string('webSite')->nullable();
            $table->bigInteger('credit')->default(0);
            $table->string('skill')->nullable();
            $table->boolean('block')->default(0);
            $table->string('username');
            $table->boolean('admin')->default(false);
            $table->string('cardDigit')->nullable();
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
