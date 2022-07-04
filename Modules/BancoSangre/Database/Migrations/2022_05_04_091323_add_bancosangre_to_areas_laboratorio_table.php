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
            'Nombre'            => 'Examen basico de sangre',
            'IdAreaLaboratorio' => $area->IdAreaLaboratorio,
        ]);
        $rawPruebas = collect([]);

        $pruebas = $rawPruebas->map(function ($prueba){
            return [
                'Descripcion'             => $prueba['Descripcion'],
            ];
        });

        $plantilla->pruebas()->saveMany([new Prueba([
            'Descripcion',
            'Orden',
            'Medida',
            'TieneValorReferencial',
            'EsPlantilla',
            'TipoValorReferencial',
            'MinimoValorReferencial',
            'MaximoValorReferencial',
            'Metodo',
            'TipoCampo',
            'DatosCombo',
            'clave_p',
            'tiene_val_ref_det',
            'val_ref_det'
        ])]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        AreaLaboratorio::where('Nombre', 'BANCO DE SANGRE')->delete();
    }
}
