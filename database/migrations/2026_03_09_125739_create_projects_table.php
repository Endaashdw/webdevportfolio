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
        Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('icon');          // "🗡️"
        $table->text('description');
        $table->string('engine_tag');    // "Unity · C# · 2024"
        $table->string('thumb_class');   // "thumb-1" through "thumb-4" (CSS class)
        $table->json('tags');            // ["Unity 2022","C#","NavMesh","ProGen"]
        $table->boolean('is_featured')->default(false);  // true = shows in slider
        $table->integer('sort_order')->default(0);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
