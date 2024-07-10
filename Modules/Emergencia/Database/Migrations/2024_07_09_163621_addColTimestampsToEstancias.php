<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColTimestampsToEstancias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AtencionesEstanciaHospitalaria', function (Blueprint $table) {
            $table->dateTime('CreatedAt')->nullable();
            $table->dateTime('UpdatedAt')->nullable();
        });

        DB::connection('sigh')->statement("UPDATE AtencionesEstanciaHospitalaria SET
            CreatedAt = (CAST(FechaOcupacion AS DATETIME) + CAST(HoraOcupacion AS DATETIME)),
            UpdatedAt = (
                CASE 
                    WHEN FechaDesocupacion IS NOT NULL THEN CAST(FechaDesocupacion AS DATETIME) + CAST(HoraDesocupacion AS DATETIME)
                    ELSE NULL
                END
            )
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
            $table->dropColumn('CreatedAt');
            $table->dropColumn('UpdatedAt');
        });
    }
}
