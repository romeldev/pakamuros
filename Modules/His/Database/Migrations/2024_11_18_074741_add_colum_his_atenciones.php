<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumHisAtenciones extends Migration
{

    public function up()
    {
        Schema::table('HisAtenciones', function(Blueprint $table){
            $table->string('Numeroafiliacion',15)->nullable()->after('HoraIngreso');
            $table->string('Estadoregistro',1)->nullable();
            $table->string('IdUps',12)->nullable()->after('IdTipoServicio');
            $table->string('IdEstablecimiento',12)->nullable()->after('IdUps');
            $table->string('Fgdiag',12)->nullable()->after('IdAtencion');
            $table->string('Componente')->nullable()->after('Fgdiag');
            $table->date('FechaUltimaRegla')->nullable()->after('IdSexo');
            $table->integer('IdCondicionGestante')->nullable()->after('FechaUltimaRegla');

            $table->string('IdPais',3)->nullable()->after('NroArchivo');
            $table->string('PacienteIdEstablecimiento',12)->nullable()->after('FechaNacimiento');
            $table->string('IdFlag',12)->nullable()->after('IdTipoCondicionALEstab');

        });
    }


    public function down()
    {
        Schema::table('HisAtenciones', function(Blueprint $table){
            $table->dropColumn('Numeroafiliacion');
            $table->dropColumn('Estadoregistro');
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
