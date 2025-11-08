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
        Schema::create('temp_lessons', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('simulateId')->nullable();
            $table->foreignId('course_id');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade')->onUpdate('cascade');
            $table->string('url')->nullable();
            $table->integer('type')->default(2);
            $table->bigInteger('section')->nullable();
            $table->string('title')->nullable();
            $table->boolean('locked')->default(true);
            $table->string('sourceFile')->nullable();
            $table->integer('version');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_lessons');
    }
};
