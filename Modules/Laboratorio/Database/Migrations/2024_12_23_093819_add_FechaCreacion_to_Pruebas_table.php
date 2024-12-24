<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddFechaCreacionToPruebasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->timestamp('FechaCreacion')->useCurrent()->nullable();
        });

        DB::statement("UPDATE Pruebas
                        SET Pruebas.FechaCreacion = temp.FechaCreacion
                        FROM Pruebas
                        INNER JOIN Examenes AS temp ON temp.IdExamen = Pruebas.IdExamen
                        WHERE temp.IdExamen IS NOT NULL;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->dropColumn('FechaCreacion');
        });
    }
}
