<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retours', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('utile');
            $table->date('date_retour');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('contenu_id');

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('contenu_id')->constrained('contenus')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retours');
    }
};
