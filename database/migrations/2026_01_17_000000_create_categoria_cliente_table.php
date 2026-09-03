<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriaClienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categoria_cliente', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('categoria_id');
            $table->unsignedBigInteger('cliente_id');
            $table->timestamps();

            // Índices para mejorar el rendimiento
            $table->index('categoria_id');
            $table->index('cliente_id');
            
            // Asegurar que no se repitan las mismas combinaciones
            $table->unique(['categoria_id', 'cliente_id']);

            // Foreign keys (opcional, descomentar si tienes las llaves foráneas habilitadas)
            // $table->foreign('categoria_id')->references('id')->on('categorias')->onDelete('cascade');
            // $table->foreign('cliente_id')->references('id')->on('clients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categoria_cliente');
    }
}
