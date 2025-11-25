<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reparaciones', function (Blueprint $table) {
            $table->id();

            // Información General
            $table->unsignedBigInteger('marca_id')->nullable();
            $table->unsignedBigInteger('modelo_id')->nullable();
            $table->unsignedBigInteger('nombre_modelo_id')->nullable();
            $table->string('prefijo_serie')->nullable();
            $table->string('rango_serie')->nullable();

            // Categoría y Componente
            $table->unsignedBigInteger('categoria_id')->nullable();
            $table->unsignedBigInteger('componente_id')->nullable();
            $table->string('referencia')->nullable();
            $table->boolean('es_reparacion')->default(true); // Si/No
            $table->enum('tipo_componente', ['Empaquetadura', 'Componente'])->nullable();

            // Foreign keys
            $table->foreign('marca_id')->references('id')->on('marcas')->onDelete('set null');
            $table->foreign('modelo_id')->references('id')->on('modelos')->onDelete('set null');
            $table->foreign('nombre_modelo_id')->references('id')->on('nombre_modelos')->onDelete('set null');
            $table->foreign('categoria_id')->references('id')->on('categorias')->onDelete('set null');
            $table->foreign('componente_id')->references('id')->on('componentes')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reparaciones');
    }
};
