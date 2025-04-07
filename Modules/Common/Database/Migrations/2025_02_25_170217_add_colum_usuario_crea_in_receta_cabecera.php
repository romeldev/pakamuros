<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumUsuarioCreaInRecetaCabecera extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->unsignedInteger('IdUsuarioCrea')->nullable();

            $table->foreign('IdUsuarioCrea')->references('IdEmpleado')->on('Empleados');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->dropForeign(['IdUsuarioCrea']);
            $table->dropColumn('IdUsuarioCrea');
        });
    }
}
