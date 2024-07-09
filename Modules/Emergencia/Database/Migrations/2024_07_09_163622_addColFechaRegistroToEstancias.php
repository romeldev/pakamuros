<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColFechaRegistroToEstancias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AtencionesEstanciaHospitalaria', function (Blueprint $table) {
            $table->dateTime('FechaRegistro')->nullable();
            $table->dateTime('CreatedAt')->nullable();
            $table->dateTime('UpdatedAt')->nullable();

            // update FechaOcupacion y HoraOcupacion nullables
            $table->dateTime('FechaOcupacion')->nullable()->change();
            $table->string('HoraOcupacion', 5)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('AtencionesEstanciaHospitalaria', function (Blueprint $table) {
            $table->dropColumn('FechaRegistro');
            $table->dropColumn('CreatedAt');
            $table->dropColumn('UpdatedAt');

            $table->dateTime('FechaOcupacion')->nullable(false)->change();
            $table->string('HoraOcupacion', 5)->nullable(false)->change();
        });
    }
}
