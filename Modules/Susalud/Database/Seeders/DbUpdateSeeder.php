<?php

namespace Modules\Susalud\Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Susalud\Services\ExcelService;

class DbUpdateSeeder extends Seeder
{
    public function run()
    {
        $path = base_path('Modules/Susalud/Database/Seeders/data/BDUPDATE.xlsx');

        $excelService = new ExcelService($path);

        $HOMOTABLASCATALOGO_DATA = $excelService->getSheetByName('HOMOTABLASCATALOGO', true);
        $HOMOTABLASCATALOGO_DATA = $HOMOTABLASCATALOGO_DATA->map(function ($row) {
            $row['CREATED_AT'] = now();
            return $row;
        });
        DB::table('SUSALUD_HOMOTABLASCATALOGO')->truncate();
        DB::table('SUSALUD_HOMOTABLASCATALOGO')->insert($HOMOTABLASCATALOGO_DATA->toArray());

        $HOMOCAMPOSCATALOGO_DATA = $excelService->getSheetByName('HOMOCAMPOSCATALOGO', true);
        $HOMOCAMPOSCATALOGO_DATA = $HOMOCAMPOSCATALOGO_DATA->map(function ($row) {
            $row['CREATED_AT'] = now();
            return $row;
        });
        DB::table('SUSALUD_HOMOCAMPOSCATALOGO')->truncate();
        DB::table('SUSALUD_HOMOCAMPOSCATALOGO')->insert($HOMOCAMPOSCATALOGO_DATA->toArray());

        $VERSIONES_DATA = $excelService->getSheetByName('VERSIONES', true);
        $VERSIONES_DATA = $VERSIONES_DATA->map(function ($row) {
            $row['DE_FECHA'] = Carbon::parse($row['DE_FECHA'])->format('Y-m-d H:i:s');
            $row['CREATED_AT'] = now();
            return $row;
        });
        DB::table('SUSALUD_VERSIONES')->truncate();
        DB::table('SUSALUD_VERSIONES')->insert($VERSIONES_DATA->toArray());

        $VERSION_ACTUAL_DATA = $excelService->getSheetByName('VERSION_ACTUAL', true);
        $VERSION_ACTUAL_DATA = $VERSION_ACTUAL_DATA->map(function ($row) {
            $row['CREATED_AT'] = now();
            return $row;
        });
        DB::table('SUSALUD_VERSION_ACTUAL')->truncate();
        DB::table('SUSALUD_VERSION_ACTUAL')->insert($VERSION_ACTUAL_DATA->toArray());
    }
}
