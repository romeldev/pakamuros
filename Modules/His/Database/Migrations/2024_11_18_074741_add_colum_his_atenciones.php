<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumHisAtenciones extends Migration
{

    public function up()
    {
        Schema::table('HisAtenciones', function(Blueprint $table){
            $table->string('NumeroAfiliacion',15)->nullable();
            $table->string('EstadoRegistro',1)->nullable();
            $table->string('IdUps',12)->nullable();
            $table->string('IdEstablecimiento',12)->nullable();
            $table->string('Fgdiag',12)->nullable();
            $table->string('Componente')->nullable();
            $table->date('FechaUltimaRegla')->nullable();
            $table->integer('IdCondicionGestante')->nullable();

            $table->integer('IdPais')->nullable();
            $table->string('IdEstablecimientoPaciente',12)->nullable();
            $table->string('IdFlag',12)->nullable();

        });
    }


    public function down()
    {
        Schema::table('HisAtenciones', function(Blueprint $table){
            $table->dropColumn('NumeroAfiliacion');
            $table->dropColumn('EstadoRegistro');
            $table->dropColumn('IdUps');
            $table->dropColumn('IdEstablecimiento');
            $table->dropColumn('Fgdiag');
            $table->dropColumn('Componente');
            $table->dropColumn('FechaUltimaRegla');
            $table->dropColumn('IdCondicionGestante');

            $table->dropColumn('IdPais');
            $table->dropColumn('PacienteIdEstablecimiento');
            $table->dropColumn('IdFlag');

        });
    }
}
