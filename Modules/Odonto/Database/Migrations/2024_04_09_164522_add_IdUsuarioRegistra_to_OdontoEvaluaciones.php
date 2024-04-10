<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdUsuarioRegistraToOdontoEvaluaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('OdontoEvaluaciones', function (Blueprint $table) {
            $table->unsignedBigInteger('IdUsuarioRegistra')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('OdontoEvaluaciones', function (Blueprint $table) {
            $table->dropColumn('IdUsuarioRegistra');
        });
    }
}
