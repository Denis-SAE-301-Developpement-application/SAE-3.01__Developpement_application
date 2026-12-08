<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contenus', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titre', 150);
            $table->string('chemin_fichier', 255)->nullable();
            $table->text('texte')->nullable();
            $table->decimal('valence', 4, 2);
            $table->decimal('arousal', 4, 2);
            $table->string('auteur', 100)->nullable();
            $table->boolean('actif')->default(true);
            $table->unsignedInteger('categorie_id');
            $table->timestamps();

            $table->foreignId('categorie_id')->constrained('categories_contenu')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contenus');
    }
};
