<?php

use App\Models\Configuracion\SubclasificacionDiagnostico;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddNewSubClasificacionInSubClasificacionDiagnosticos extends Migration
{

    public function up()
    {
         DB::connection('sigh')->table('SubclasificacionDiagnosticos')
                                ->insert([
                                    ['IdSubclasificacionDx' => SubclasificacionDiagnostico::max('IdSubclasificacionDx') + 1, 'Codigo' => 'P', 'Descripcion' => 'Presuntivo', 'IdClasificacionDx' => 11, 'IdTipoServicio' => 1],
                                    ['IdSubclasificacionDx' => SubclasificacionDiagnostico::max('IdSubclasificacionDx') + 2, 'Codigo' => 'D', 'Descripcion' => 'Definitivo', 'IdClasificacionDx' => 11, 'IdTipoServicio' => 1],
                                    ['IdSubclasificacionDx' => SubclasificacionDiagnostico::max('IdSubclasificacionDx') + 3, 'Codigo' => 'R', 'Descripcion' => 'Repetido', 'IdClasificacionDx' => 11, 'IdTipoServicio' => 1]
                                ]);
    }

    public function down()
    {
        SubclasificacionDiagnostico::where('IdClasificacionDx', 11)
                                    ->delete();
    }
}
