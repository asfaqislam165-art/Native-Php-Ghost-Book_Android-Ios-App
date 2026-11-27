<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->unsignedInteger('serial_number')->default(1);
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('cover_image')->nullable(); // Optional cover image
            $table->longText('content');
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();

            $table->index(['category_id', 'is_published', 'serial_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
