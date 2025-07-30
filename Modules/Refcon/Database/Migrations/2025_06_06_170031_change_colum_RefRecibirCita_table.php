<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumRefRecibirCitaTable extends Migration
{

    public function up()
    {
        Schema::table('RefRecibirCita', function (Blueprint $table) {
            $table->renameColumn('IdCuenta','IdAtencion');

            $table->index('IdAtencion','idx_IdAtencion');
            $table->index('IdReferencia', 'idx_IdReferencia');
            $table->index('IdServicio', 'idx_IdServicio');
        });
    }


    public function down()
    {
        Schema::table('RefRecibirCita', function (Blueprint $table) {

            $table->dropIndex('idx_IdAtencion');
            $table->dropIndex('idx_IdReferencia');
            $table->dropIndex('idx_IdServicio');

            $table->renameColumn('IdAtencion','IdCuenta');

        });
    }
}
