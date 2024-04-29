<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHisAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('HisAtenciones', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('IdAtencion')->unique();
            $table->unsignedBigInteger('IdServicio');
            $table->unsignedBigInteger('IdMedico');
            $table->unsignedBigInteger('IdPaciente');
            $table->unsignedBigInteger('IdTipoServicio');
            $table->date('FechaIngreso');
            $table->string('HoraIngreso',5);
            $table->string('ApellidoPaterno',40);
            $table->string('ApellidoMaterno',40);
            $table->string('PrimerNombre',40);
            $table->string('SegundoNombre',40)->nullable();
            $table->date('FechaNacimiento')->nullable();
            $table->unsignedBigInteger('IdTipoDoc');//
            $table->string('NroDocumento',12);//
            $table->integer('NroArchivo');//
            $table->unsignedBigInteger('IdDistritoProcedencia')->nullable();//
            $table->unsignedBigInteger('IdCentroPobladoProcedencia')->nullable();//
            $table->unsignedBigInteger('IdFinanciamiento');//
            $table->unsignedBigInteger('IdEtnia')->nullable();//
            $table->integer('Edad')->nullable();//
            $table->unsignedBigInteger('IdEdad')->nullable();//
            $table->unsignedBigInteger('IdSexo')->nullable();//

            $table->string('Pc',10)->nullable();//
            $table->string('Pab',10)->nullable();//
            $table->string('Peso',10)->nullable();//
            $table->string('Talla',10)->nullable();//
            $table->string('Hb',10)->nullable();//

            $table->unsignedBigInteger('IdTipoCondicionAlServicio')->nullable();//
            $table->unsignedBigInteger('IdTipoCondicionALEstab')->nullable();//

            
            $table->dateTime('FechaCrea');
            $table->dateTime('FechaModifica')->nullable();
            $table->unsignedBigInteger('IdUsuarioCrea');
            $table->unsignedBigInteger('IdUsuarioModifica')->nullable();
            $table->string('Estado',1)->default('1');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('HisAtenciones');
    }
}
