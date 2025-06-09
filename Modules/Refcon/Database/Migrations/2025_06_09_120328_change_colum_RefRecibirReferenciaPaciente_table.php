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

        });
    }

    public function down()
    {
        Schema::table('RefRecibirReferenciaPaciente', function (Blueprint $table) {
             $table->renameColumn('IdAtencion','IdCuenta');

        });
    }
}
