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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('lastname');
            $table->string('document')->unique();
            $table->string('tituloacademico');
            $table->string('telefono');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('estado');
            $table->rememberToken();
            $table->timestamps();
        });
        Schema::create('perfil_imagens', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id')->on('users');

            $table->string('url');
            $table->timestamps();
        });
        Schema::create('ciclos', function (Blueprint $table) {
            $table->id();
            $table->date('fechainicio');
            $table->date('fechafin');
            $table->string('estado');
            $table->timestamps();
        });
        Schema::create('periodos', function (Blueprint $table) {
            $table->id();
            $table->string('periodo');
            $table->string('estado');
            $table->timestamps();
        });
        Schema::create('paralelos', function (Blueprint $table) {
            $table->id();
            $table->string('paralelo');
            $table->string('estado');
            $table->timestamps();
        });
        Schema::create('periodos_paralelos', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('periodo_id');
            $table->foreign('periodo_id')->references('id')->on('periodos');

            $table->unsignedBigInteger('paralelo_id');
            $table->foreign('paralelo_id')->references('id')->on('paralelos');

            $table->string('estado');
            $table->timestamps();
        });
        Schema::create('camposde_formacions', function (Blueprint $table) {
            $table->id();
            $table->string('nameformation');
            $table->string('estado');
            $table->timestamps();
        });
        Schema::create('unidad_curriculars', function (Blueprint $table) {
            $table->id();
            $table->string('nameunidad');
            $table->string('estado');
            $table->timestamps();
        });
        Schema::create('modalidades', function (Blueprint $table) {
            $table->id();
            $table->string('namemodalidad');
            $table->string('estado');
            $table->timestamps();
        });
        Schema::create('jornadas', function (Blueprint $table) {
            $table->id();
            $table->string('namejornada');
            $table->string('estado');
            $table->timestamps();
        });
        Schema::create('carreras', function (Blueprint $table) {
            $table->id();
            $table->string('namecarrera');

            $table->unsignedBigInteger('modalidad_id');
            $table->foreign('modalidad_id')->references('id')->on('modalidades');
            
            $table->integer('semanasdeclasecarrera');
            $table->string('estado');
            $table->string('urlbanner')->nullable();

            $table->timestamps();
        });
        Schema::create('materias', function (Blueprint $table) {
            $table->id();
            $table->string('namemateria');
            $table->string('codigomateria');
            $table->integer('horastotales');

            $table->unsignedBigInteger('carrera_id');
            $table->foreign('carrera_id')->references('id')->on('carreras');

            $table->unsignedBigInteger('campo_id');
            $table->foreign('campo_id')->references('id')->on('camposde_formacions');

            $table->unsignedBigInteger('unidad_id');
            $table->foreign('unidad_id')->references('id')->on('unidad_curriculars');


            $table->text('descripcionmateria');
            $table->text('objetivosmateria');
            $table->text('resultadosmateria');

            $table->string('estado');

            $table->timestamps();
        });
        Schema::create('materias_de_docentes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('docente_id');
            $table->foreign('docente_id')->references('id')->on('users');

            $table->unsignedBigInteger('materia_id');
            $table->foreign('materia_id')->references('id')->on('materias');

            $table->timestamps();
        });
        Schema::create('periodos_por_materias', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('periodosyparalelos_id');
            $table->foreign('periodosyparalelos_id')->references('id')->on('periodos_paralelos');

            $table->unsignedBigInteger('materia_id');
            $table->foreign('materia_id')->references('id')->on('materias');

            $table->timestamps();
        });

        Schema::create('silabos', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('usuario_id');
            $table->foreign('usuario_id')->references('id')->on('users');

            $table->unsignedBigInteger('ciclo_id');
            $table->foreign('ciclo_id')->references('id')->on('ciclos');

            $table->unsignedBigInteger('periodo_id');
            $table->foreign('periodo_id')->references('id')->on('periodos_por_materias');

            $table->unsignedBigInteger('materia_id');
            $table->foreign('materia_id')->references('id')->on('materias');

            $table->unsignedBigInteger('jornada_id');
            $table->foreign('jornada_id')->references('id')->on('jornadas');

            $table->integer('diasalasemana');
            $table->string('estado');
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
        Schema::dropIfExists('users');
    }
};
