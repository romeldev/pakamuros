<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Models\old\PruebaPlantillaDeprecated;
use Modules\Laboratorio\Models\v1\PruebaPlantilla;

class CreatePruebaPlantillasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('LabPruebaPlantillas', function (Blueprint $table) {
            $table->id('IdPruebaPlantilla');
            $table->string('Descripcion');
            $table->integer('Orden');
            $table->string('CodigoInterno', 50)->unique();
            $table->string('Metodo')->nullable();
            $table->string('Medida')->nullable();
            $table->boolean('TieneValorReferencial')->default(false);
            $table->string('TipoValorReferencial')->nullable();
            $table->decimal('MinimoValorReferencial', 10, 4)->nullable();
            $table->decimal('MaximoValorReferencial', 10, 4)->nullable();
            $table->string('TipoCampo');
            $table->text('DatosCombo')->nullable();
            $table->boolean('TieneValRefDet')->default(false);
            $table->string('ValRefDet')->nullable();
            $table->string('Adicional')->nullable();
            $table->string('ClaveInterfazado')->nullable();
            $table->boolean('Estado')->default(true);
            $table->bigInteger('IdPruebaMigrada')->nullable();
            $table->timestamps();
        });

        $this->data();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('LabPruebaPlantillas');
    }

    private function data()
    {
        $records = PruebaPlantillaDeprecated::whereHas('pruebas')->get();
        foreach ($records as $record) {
            $codigo = strtoupper($record->Descripcion);
            if (trim($record->Medida) != '') {
                $codigo .= '|' . $record->Medida;
            }
            if ($old = PruebaPlantilla::where('CodigoInterno', $codigo)->first()) {
                $codigo .= '|' . $record->IdPrueba;
            }
            $new =  [
                'Descripcion' => $record->Descripcion,
                'Orden' => $record->Orden,
                'CodigoInterno' => $codigo,
                'Metodo' => $record->Metodo,
                'Medida' => $record->Medida,
                'TieneValorReferencial' => $record->TieneValorReferencial,
                'TipoValorReferencial' => $record->TipoValorReferencial,
                'MinimoValorReferencial' => $record->MinimoValorReferencial,
                'MaximoValorReferencial' => $record->MaximoValorReferencial,
                'TipoCampo' => $record->TipoCampo,
                'DatosCombo' => is_array($record->DatosCombo) ? json_encode($record->DatosCombo) : $record->DatosCombo, // Convierte el array a JSON
                'TieneValRefDet' => $record->tiene_val_ref_det,
                'ValRefDet' => is_array($record->val_ref_det) ? json_encode($record->val_ref_det) : $record->val_ref_det, // Convierte el array a JSON
                'Adicional' => $record->Adicional,
                'ClaveInterfazado' => $record->ClaveInterfazado,
                'IdPruebaMigrada' => $record->IdPrueba,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            DB::table('LabPruebaPlantillas')->insert($new);
        }
    }
}
