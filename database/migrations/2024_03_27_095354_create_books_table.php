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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('poster')->nullable();
            $table->string('name');
            $table->text('description');
            $table->text('pdf')->nullable();
            $table->tinyInteger('level')->default(1);
            $table->tinyInteger('language')->default(1);
            $table->foreignId('category');
            $table->foreign('category')->references('id')->on('categories')->onUpdate('CASCADE');
            $table->foreignId('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('CASCADE');
            $table->tinyInteger('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
