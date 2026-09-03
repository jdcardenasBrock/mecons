<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCategoriaClienteTableToUseCategoriaCliente extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('categoria_cliente', function (Blueprint $table) {
            // Agregar foreign key que apunta a categorias_clientes
            $table->foreign('categoria_id')->references('id')->on('categorias_clientes')->onDelete('cascade');
            $table->foreign('cliente_id')->references('id')->on('clients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categoria_cliente', function (Blueprint $table) {
            $table->dropForeign(['categoria_id']);
            $table->dropForeign(['cliente_id']);
        });
    }
}
