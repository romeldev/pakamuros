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
            // update FechaOcupacion y HoraOcupacion nullables
            $table->dateTime('FechaOcupacion')->nullable()->change();
            $table->string('HoraOcupacion', 5)->nullable()->change();
        });

        DB::connection('sigh')->statement("UPDATE AtencionesEstanciaHospitalaria SET
            FechaRegistro = (CAST(FechaOcupacion AS DATETIME) + CAST(HoraOcupacion AS DATETIME))
        ");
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
            $table->dateTime('FechaOcupacion')->nullable(false)->change();
            $table->string('HoraOcupacion', 5)->nullable(false)->change();
        });
    }
}
