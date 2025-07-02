<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsInHisAtencionesTable extends Migration
{

    public function up()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {

            $table->string('IdCitaMinsa',11)->change()->index('idx_IdCitaMinsa');

            $table->dateTime('FechaModifica')->nullable();
            $table->unsignedInteger('IdUsuarioModifica')->nullable();

            $table->dateTime('FechaEnvio')->nullable();
            $table->unsignedInteger('IdUsuarioEnvio')->nullable()->index('idx_IdUsuarioEnvio');
            $table->string('Accion',1)->nullable();

            $table->string('IdPaquete',10)->nullable()->index('idx_IdPaquete');

        });
    }


    public function down()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {

            $table->string('IdCitaMinsa',20)->change();

            $table->dropIndex('idx_IdCitaMinsa');
            $table->dropIndex('idx_IdUsuarioEnvio');
            $table->dropIndex('idx_IdPaquete');

            $table->dropColumn('FechaModifica');
            $table->dropColumn('IdUsuarioModifica');
            $table->dropColumn('FechaEnvio');

            $table->dropColumn('IdUsuarioEnvio');
            $table->dropColumn('Accion');
            $table->dropColumn('IdPaquete');
        });
    }
}
