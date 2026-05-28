<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('ingredients');
            $table->text('preparation_method');
            $table->integer('preparation_time')->nullable();
            $table->string('difficulty')->default('Médio');
            $table->integer('servings')->default(4);
            $table->string('image')->nullable();
            $table->decimal('rating', 3, 1)->default(4.5);
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};