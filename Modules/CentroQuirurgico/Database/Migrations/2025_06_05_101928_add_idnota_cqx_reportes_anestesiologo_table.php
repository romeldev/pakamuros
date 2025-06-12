<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdnotaCqxReportesAnestesiologoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_reportes_anestesiologo', function (Blueprint $table) {
           $table->foreignId('IdNota')->nullable();



        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::table('cqx_reportes_anestesiologo', function (Blueprint $table) {
            $table->dropColumn('IdNota');
        });
    }
}
