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
            return json_encode(['Resultado' => $value, 'FechaCreacion' => null]);
        };
        foreach ($records as $key => $row) {
            // if (is_object(json_decode($row->hemoglobina)))  continue;
            $row->hemoglobina = $callback($row->hemoglobina);
            $row->grupo_sanguineo = $callback($row->grupo_sanguineo);
            $row->factor_rh = $callback($row->factor_rh);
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
