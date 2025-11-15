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
        Schema::create('horas', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('silabo_id');
            $table->foreign('silabo_id')->references('id')->on('silabos');

            $table->integer('totalhorasdocencia');
            $table->integer('totalhoraspractica');
            $table->integer('totalhorasautonomas');
            $table->integer('totalhorassilabo');
            $table->timestamps();
        });

        Schema::create('contenidos', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('silabo_id');
            $table->foreign('silabo_id')->references('id')->on('silabos');

            // $table->unsignedBigInteger('unidad_id');
            // $table->foreign('unidad_id')->references('id')->on('unidades');

            $table->date('fechainicio');
            $table->time('horainicio');
            $table->time('horafin');
            $table->string('tema');
            $table->string('material');
            $table->integer('horasdocencia');
            $table->integer('horaspractica');
            $table->integer('horasautonomas');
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
        Schema::dropIfExists('contenidos');
    }
};
