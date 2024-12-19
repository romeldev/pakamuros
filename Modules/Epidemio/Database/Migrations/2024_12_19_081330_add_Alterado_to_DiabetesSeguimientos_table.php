<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAlteradoToDiabetesSeguimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('DiabetesSeguimientos', function (Blueprint $table) {
            $table->boolean('Alterado')->default(false)->after('IdSeguimiento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('DiabetesSeguimientos', function (Blueprint $table) {
            $table->dropColumn('Alterado');
        });
    }
}
