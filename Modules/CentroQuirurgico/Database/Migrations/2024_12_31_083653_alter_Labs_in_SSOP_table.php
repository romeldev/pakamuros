<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\CentroQuirurgico\Models\SOPSolicitud;

class AlterLabsInSSOPTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_solicitud_sala_operaciones', function (Blueprint $table) {
            $table->text('hemoglobina')->change();
            $table->text('grupo_sanguineo')->change();
            $table->text('factor_rh')->change();
        });
        $records = SOPSolicitud::get();
        $callback = function ($value) {
            return ['Resultado' => $value, 'FechaCreacion' => null];
        };
        foreach ($records as $key => $row) {
            // if (is_object(json_decode($row->hemoglobina)))  continue;
            $row->Hemoglobina = $callback($row->hemoglobina);
            $row->GrupoSanguineo = $callback($row->grupo_sanguineo);
            $row->FactorRH = $callback($row->factor_rh);
            $row->save();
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
