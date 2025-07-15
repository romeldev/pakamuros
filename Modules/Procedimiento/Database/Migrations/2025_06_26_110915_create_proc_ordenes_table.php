<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcOrdenesTable extends Migration
{

    public function up()
    {
        Schema::create('ProcOrdenes', function (Blueprint $table) {
            
            $table->id('IdOrden');
            $table->foreignId('IdAtencion')->index();
            $table->foreignId('IdTipoServicio')->index();
            $table->foreignId('IdServicioSolicita')->index()->nullable();
            $table->foreignId('IdMedicoSolicita')->nullable();
            $table->foreignId('IdPaciente')->index();
            $table->foreignId('IdFuenteFinanciamiento');
            $table->string('NroDocumento',12);
            $table->string('ApellidoPaterno',40);
            $table->string('ApellidoMaterno',40);
            $table->string('Nombres',100);
            $table->foreignId('IdReceta')->nullable();
            $table->foreignId('IdEvolucion')->nullable();
            $table->foreignId('IdServicioAtiende')->index();
            $table->foreignId('IdMedicoAtiende');
            $table->text('DescripcionMotivo')->nullable();
            $table->text('DescripcionProcedimiento')->nullable();
            $table->text('DescripcionResultado')->nullable();
            $table->text('Recomendaciones')->nullable();
            $table->boolean('Complicacion')->default(false);
            $table->text('ComplicacionText')->nullable();
            $table->string('Condicion',3)->nullable();
            $table->string('OtraCondicion')->nullable();
            $table->datetime('FechaRegistro');
            $table->datetime('FechaIngreso');
            $table->datetime('FechaEgreso')->nullable();
            $table->foreignId('IdUsuario');
            $table->boolean('Estado')->default(true);
            $table->foreignId('IdUsuarioAnula')->nullable();
            $table->string('MotivoAnula')->nullable();
            $table->datetime('FechaAnula')->nullable();


        });
    }


    public function down()
    {
        Schema::dropIfExists('ProcOrdenes');
    }
}
