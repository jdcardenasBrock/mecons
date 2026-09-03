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
        Schema::create('repuestos_reparacion', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reparacion_id');
            $table->string('referencia');
            $table->text('descripcion')->nullable();
            $table->integer('cantidad')->default(1);
            $table->text('notas')->nullable();
            $table->foreign('reparacion_id')->references('id')->on('reparaciones')->onDelete('cascade');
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
        Schema::dropIfExists('repuestos_reparacion');
    }
};
