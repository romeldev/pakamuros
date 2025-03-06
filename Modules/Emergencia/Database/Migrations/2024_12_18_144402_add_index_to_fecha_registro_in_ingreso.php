<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexToFechaRegistroInIngreso extends Migration
{

    public function up()
    {
        Schema::table('em_ingresos', function (Blueprint $table) {
            $table->index('FechaRegistro', 'fecha_registro');
        });
    }


    public function down()
    {
        Schema::table('em_ingresos', function (Blueprint $table) {
            $table->dropIndex('fecha_registro');
        });
    }
}
