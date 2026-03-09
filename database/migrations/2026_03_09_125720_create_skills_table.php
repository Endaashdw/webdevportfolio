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
        Schema::create('skills', function (Blueprint $table) {
        $table->id();
        $table->string('category');      // "Game Development"
        $table->string('icon');          // "🎮"
        $table->string('name');          // "Unity (C#)"
        $table->integer('percentage');   // 90
        $table->boolean('is_dim')->default(false);  // true = uses dimmed bar color
        $table->integer('sort_order')->default(0);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
