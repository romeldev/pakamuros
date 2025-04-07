<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterDescripcionInAnatoInformesMicroTable extends Migration
{
    public function up()
    {
        Schema::connection('sigh')->table('AnatoInformesMicro', function (Blueprint $table) {
            $table->text('Descripcion')->change();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('AnatoInformesMicro', function (Blueprint $table) {
            $table->string('Descripcion', 500)->change(); // Regresa a lo anterior si haces rollback
        });
    }
}
