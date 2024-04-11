<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLabConfHisAtencionesDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AtencionesDiagnosticos', function (Blueprint $table) {
            $table->string('labConfHIS', 10)->change();
            $table->string('labConfHIS2', 10)->nullable();
            $table->string('labConfHIS3', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('AtencionesDiagnosticos', function (Blueprint $table) {
            $table->string('labConfHIS', 3)->change();
            $table->dropColumn('labConfHIS2');
            $table->dropColumn('labConfHIS3');
        });
    }
}
