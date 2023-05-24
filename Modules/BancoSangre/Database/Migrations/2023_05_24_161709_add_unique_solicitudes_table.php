<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddUniqueSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bs_solicitudes', function (Blueprint $table) {
            $table->string('codigoPostulante', 10)->unique()->change();
            $table->string('codigoDonante', 10)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bs_solicitudes', function (Blueprint $table) {
            // $table->string('codigoPostulante', 10)->change();
            // $table->string('codigoDonante', 10)->change();
        });
    }
}
