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

        });
    }


    public function down()
    {
        Schema::table('RefRecibirCita', function (Blueprint $table) {
             $table->renameColumn('IdAtencion','IdCuenta');

        });
    }
}
