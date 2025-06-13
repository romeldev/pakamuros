<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumRefRecibirReferenciaPacienteTable extends Migration
{
 
    public function up()
    {
        Schema::table('RefRecibirReferenciaPaciente', function (Blueprint $table) {
            $table->renameColumn('IdCuenta','IdAtencion');

            $table->index('IdAtencion', 'idx_IdAtencion');
            $table->index('IdReferencia', 'idx_IdReferencia');

        });
    }

    public function down()
    {
        Schema::table('RefRecibirReferenciaPaciente', function (Blueprint $table) {

            $table->dropIndex('idx_IdAtencion');
            $table->dropIndex('idx_IdReferencia');

            $table->renameColumn('IdAtencion','IdCuenta');

        });
    }
}
