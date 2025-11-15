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
        Schema::create('plan_de_clases', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('silabo_id');
            $table->foreign('silabo_id')->references('id')->on('silabos');

            $table->integer('numero_plan')->nullable();
            $table->string('avance_plan')->nullable();
            $table->date('fechadesde_plan')->nullable();
            $table->date('fechahasta_plan')->nullable();
            $table->integer('hdoc_plan')->nullable();
            $table->integer('hpr_plan')->nullable();
            $table->integer('hau_plan')->nullable();
            $table->integer('htotal_plan')->nullable();
            $table->text('titulouni_plan')->nullable();
            $table->text('resultados_plan')->nullable();
            $table->text('objetivos_plan')->nullable();
            $table->text('contenido_plan')->nullable();
            $table->text('estrategias_plan')->nullable();
            $table->text('recursos_plan')->nullable();
            $table->string('tecnica_plan')->nullable();
            $table->string('instrumento_plan')->nullable();
            $table->string('actindi_plan')->nullable();
            $table->string('acticol_plan')->nullable();
            $table->integer('tiempo_plan')->nullable();
            $table->date('fechapresentacion_plan')->nullable();
            $table->text('metodologia_plan')->nullable();
            $table->text('producto_plan')->nullable();
            $table->text('bibliografia_plan')->nullable();
            $table->text('webgrafia_plan')->nullable();
            $table->string('docente_plan')->nullable();
            $table->string('precidente_plan')->nullable();
            $table->string('estado')->nullable();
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
        Schema::dropIfExists('plan_de_clases');
    }
};
