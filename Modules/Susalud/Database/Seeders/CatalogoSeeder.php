<?php

namespace Modules\Susalud\Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Susalud\Services\ExcelService;

class CatalogoSeeder extends Seeder
{
    public function run()
    {
        // unlimit php
        ini_set('memory_limit', '-1');

        $tables = DB::table('SUSALUD_HOMOTABLASCATALOGO')->get();

        // $this->truncateCatalogs($tables);

        $path = base_path('Modules/Susalud/Database/Seeders/data/CATALOGOS_SITEDS.xlsx');

        $excelService = new ExcelService($path);


        $excludes = [
            // 'SUSALUD_SSTM_CIE10',
            // 'SUSALUD_SSTM_TIPO_DOCUMENTO',
            // 'SUSALUD_SSTM_TIPO_FILIACION',
            // 'SUSALUD_SSTM_TIPO_MONEDA',
            // 'SUSALUD_SSTM_UBIGEO',
            // 'SUSALUD_SSTM_CALIF_SERVICIOS',
            // 'SUSALUD_SSTM_ESPECIALIDAD',
            // 'SUSALUD_SSTM_ESTADO_CARTA',
            // 'SUSALUD_SSTM_TIPO_PROCEDIMIENTO',
            // 'SUSALUD_SSTM_GENERO',
            // 'SUSALUD_SSTM_INDIC_PROCED',
            // 'SUSALUD_SSTM_GRUPCIE10',
            // 'SUSALUD_SSTM_INDI_RESTRIC',
            // 'SUSALUD_SSTM_ESTADO',
            // 'SUSALUD_SSTM_TIPO_PLAN',
            // 'SUSALUD_SSTM_IAFAS',
            // 'SUSALUD_SSTM_ESTADO_CIVIL',
            // 'SUSALUD_SSTM_TIPO_DECLARACION',
            // 'SUSALUD_SSTM_ERROR_SOLICITUD',
            // 'SUSALUD_SSTM_TIPO_ENFERMEDAD',
            // 'SUSALUD_SSTM_URL_SUSALUD',
            // 'SUSALUD_SSTM_WS_EXCEPTION',
            // 'SUSALUD_SSTM_GRUPCIE10_DET',
            // 'SUSALUD_SSTM_IPRESS',
            // 'SUSALUD_SSTM_TIPO_DIAGNOSTICO',
            // 'SUSALUD_SSTM_USO_GRUPCIE10',
            // 'SUSALUD_SSTM_PRODUCTO',
            // 'SUSALUD_SSTM_TIPO_COBERTURA',
            // 'SUSALUD_SSTM_SUB_TIPOCOBERTURA',
            // 'SUSALUD_SSTM_TIPO_AFILIACION',
            // 'SUSALUD_SSTM_TRANSFERENCIA',
        ];


        foreach($tables as $table) {
            $tableName = 'SUSALUD_' . $table->NO_TABCATA;

            if (!DB::getSchemaBuilder()->hasTable($tableName)) {
                throw new \Exception("La tabla no existe: $tableName");
            }

            if (in_array($tableName, $excludes)) {
                continue;
            }

            $data = $excelService->getSheetByName($table->NO_TABCATA, true);

            // dd($tableName, count($data), $data[0]);
            $chunks = $data->chunk(100);
            foreach ($chunks as $chunk) DB::table($tableName)->insert($chunk->toArray());
            // dd($tableName, count($data));
        }
        
    }

    private function truncateCatalogs(Collection $tables): void
    {
        foreach ($tables as $table) {
            $tableName = 'SUSALUD_' . $table->NO_TABCATA;
            if (DB::getSchemaBuilder()->hasTable($tableName)) {
                DB::table($tableName)->truncate();
            }
        }
    }
}
