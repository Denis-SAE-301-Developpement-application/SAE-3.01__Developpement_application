<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contenus_tags', function (Blueprint $table) {
            $table->unsignedInteger('contenu_id');
            $table->unsignedInteger('tag_id');

            $table->foreignId('contenu_id')->constrained('contenus')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->primary(['contenu_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contenus_tags');
    }
};
