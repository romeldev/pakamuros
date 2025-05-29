<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddGeneraSolicitudToAtenciones extends Migration
{
    public function up()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->boolean('GeneraSolicitudAP')->nullable();
        });

        // Actualizar registros existentes (Sintaxis compatible con SQL Server)
        DB::connection('sigh')->statement("
            UPDATE Atenciones
            SET GeneraSolicitudAP = CASE
                WHEN EXISTS (
                    SELECT 1 FROM AnatoSolicitudes 
                    WHERE AnatoSolicitudes.IdAtencion = Atenciones.IdAtencion
                ) THEN 1
                ELSE 0
            END
        ");
    }

    public function down()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->dropColumn('GeneraSolicitudAP');
        });
    }
}
