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
        Schema::create('recetas_generales', function (Blueprint $table) {
            $table->id();
            $table->date('fechaReceta');
            $table->string('notas');
            $table->boolean('estadoReceta')->default(false);
            $table->unsignedBigInteger('consulta_id');
            $table->foreign('consulta_id')->references('id')->on('consultas')->onDelete('cascade');
            $table->unsignedBigInteger('recetas_medicamentos_id');
            $table->foreign('recetas_medicamentos_id')->references('id')->on('receta_medicamentos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recetas_generales');
    }
};