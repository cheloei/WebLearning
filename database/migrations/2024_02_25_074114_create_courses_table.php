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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->text('poster')->nullable();
            $table->string('title')->nullable();
            $table->string('shortDescription')->nullable();
            $table->text('longDescription')->nullable();
            $table->bigInteger('price')->nullable();
            $table->integer('descount')->default(0);
            $table->tinyInteger('level')->default(1);
            $table->string('required')->nullable();
            $table->string('target')->nullable();
            $table->foreignId('teacher')->nullable();
            $table->foreign('teacher')->references('id')->on('users');
            $table->foreignId('category')->nullable();
            $table->foreign('category')->references('id')->on('categories')->onDelete('cascade');
            $table->tinyInteger('language')->default(1);
            $table->tinyInteger('status')->default(0);
            $table->integer('version')->default(0);
            $table->text('newPoster')->nullable();
            $table->string('newTitle')->nullable();
            $table->string('newShortDescription')->nullable();
            $table->text('newLongDescription')->nullable();
            $table->bigInteger('newPrice')->nullable();
            $table->integer('newDescount')->default(0);
            $table->tinyInteger('newLevel')->default(1);
            $table->string('newRequired')->nullable();
            $table->string('newQequired')->nullable();
            $table->string('newTarget')->nullable();
            $table->foreignId('newCategory')->nullable();
            $table->foreign('newCategory')->references('id')->on('categories')->onDelete('cascade');
            $table->tinyInteger('newLanguage')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
