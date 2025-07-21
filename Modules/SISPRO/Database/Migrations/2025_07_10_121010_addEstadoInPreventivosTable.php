<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddEstadoInPreventivosTable extends Migration
{
    public function up()
    {
        Schema::connection('sispro')->table('m_preventivos', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('m_preventivos', 'Estado')) {
                $table->boolean('Estado')->default(false);
            }
        });

        // Lista de códigos activos (42 items)
        $codigosActivos = [
            '003', '004', '301', '014', '015', '300', '005', '010', '408', '209', 
            '120', '019', '020', '021', '400', '013', '401', '018', '407', '304', 
            '305', '306', '409', '307', '102', '117', '313', '314', '125', '317', 
            '315', '405', '121', '127', '325', '316', '124', '211', '208', '410', 
            '319', '411'
        ];

        // Actualización en transacción segura
        DB::connection('sispro')->transaction(function () use ($codigosActivos) {
            // Resetear todos a inactivo
            DB::connection('sispro')
                ->table('m_preventivos')
                ->update(['Estado' => false]);
            
            // Activar los códigos especificados
            DB::connection('sispro')
                ->table('m_preventivos')
                ->whereIn('Codigo', $codigosActivos)
                ->update(['Estado' => true]);
        });
    }

    public function down()
    {
        Schema::connection('sispro')->table('m_preventivos', function (Blueprint $table) {
            if (Schema::connection('sispro')->hasColumn('m_preventivos', 'Estado')) {
                $table->dropColumn('Estado');
            }
        });
    }
}
