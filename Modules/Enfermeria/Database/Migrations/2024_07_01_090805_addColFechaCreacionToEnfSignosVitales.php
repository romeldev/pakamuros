<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColFechaCreacionToEnfSignosVitales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('enf_signos_vitales', function (Blueprint $table) {
            if(!Schema::hasColumn('enf_signos_vitales', 'FechaCreacion')) {
                $table->datetime('FechaCreacion')->nullable();
            }

            // renombrar la columna Fecha a FechaRegistro
            // if(Schema::hasColumn('enf_signos_vitales', 'Fecha')) {
            //     $table->renameColumn('Fecha', 'FechaRegistro');
            // }
        });


        // copiar Fecha a FechaCreacion para todos los registros existentes
        DB::statement('UPDATE enf_signos_vitales SET FechaCreacion = Fecha');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('enf_signos_vitales', function (Blueprint $table) {
            if(Schema::hasColumn('enf_signos_vitales', 'FechaCreacion')) {
                $table->dropColumn('FechaCreacion');
            }

            // if(Schema::hasColumn('enf_signos_vitales', 'FechaRegistro')) {
            //     $table->renameColumn('FechaRegistro', 'Fecha');
            // }
        });
    }
}
