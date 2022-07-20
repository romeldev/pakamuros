<?php

use App\Models\ExamenPlantilla;
use App\Models\Laboratorio\AreaLaboratorio;
use App\Models\Prueba;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBancosangreToAreasLaboratorioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $area = AreaLaboratorio::create([
            'Nombre'            => 'BANCO DE SANGRE'
        ]);
        $plantilla = ExamenPlantilla::create([
            'Descripcion'            => 'Examen basico de sangre',
            'IdAreaLaboratorio' => $area->IdAreaLaboratorio,
        ]);
        /*$rawPruebas = collect([]);

        $pruebas = $rawPruebas->map(function ($prueba){
            return new Prueba([
                'Descripcion'             => $prueba['Descripcion'],
                'Orden'                   => $prueba['Orden'],
                'Medida'                  => $prueba['Medida'],
                'TieneValorReferencial'   => $prueba['TieneValorReferencial'],
                'EsPlantilla'             => $prueba['EsPlantilla'],
                'MinimoValorReferencial'  => $prueba['MinimoValorReferencial'],
                'MaximoValorReferencial'  => $prueba['MaximoValorReferencial'],
                'Metodo'                  => $prueba['Metodo'],
                'TipoCampo'               => $prueba['TipoCampo'],
                'clave_p'                 => $prueba['clave_p'],
                'tiene_val_ref_det'       => $prueba['tiene_val_ref_det'],
                'val_ref_det'             => $prueba['val_ref_det'],
            ]);
        });

        $plantilla->pruebas()->saveMany($pruebas);*/
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $bs = AreaLaboratorio::where('Nombre', 'BANCO DE SANGRE')->first();
        ExamenPlantilla::where('IdAreaLaboratorio', $bs->IdAreaLaboratorio)->delete();
        $bs->delete();
    }
}
