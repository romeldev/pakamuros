<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class deleteOldRecordRefconInMigrationTable extends Migration
{
    /**
     * Run the migrations.
     *p
     * @return void
     */
    public function up()
    {
        $data = [
            '2024_01_22_144649_create_RefUps_table',
            '2024_01_22_144650_create_RefEstadosSolicitud_table',
            '2024_01_22_144651_create_RefTiposDocumento_table',
            '2024_01_23_110247_create_RefMotivosReferencia_table',
            '2024_01_23_110257_create_RefCondicionesPacienteRef_table',
            '2024_01_23_110260_create_RefCondicionesPacienteCon_table',
            '2024_01_23_110261_create_RefCalificacionesReferencia_table',
            '2024_01_23_110309_create_RefTiposTransporte_table',
        ];

        foreach ($data as $key => $value) {
            DB::table('migrations')->where('migration', 'like', $value)->delete();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        
    }
}
