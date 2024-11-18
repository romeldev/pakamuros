<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMovOrigenNumeroToFarmMovimientoNotaIngresoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmMovimientoNotaIngreso', function (Blueprint $table) {
            $table->string('MovOrigenNumero', 50)->nullable();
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
        Schema::connection('sigh')->table('farmMovimientoNotaIngreso', function (Blueprint $table) {
            $table->dropColumn('MovOrigenNumero');
        });
    }

    private function data()
    {
        DB::connection('sigh')->table('farmMovimientoNotaIngreso as NotaIngreso')
            ->join('farmMovimiento as Ingreso', function (\Illuminate\Database\Query\JoinClause $join) {
                $join->on('Ingreso.MovNumero', '=', 'NotaIngreso.MovNumero');
            })
            ->join('farmMovimiento as Salida', function (\Illuminate\Database\Query\JoinClause $join) {
                $join->on('Salida.idAlmacenOrigen', '=', 'Ingreso.idAlmacenOrigen')
                    ->on('Salida.idAlmacenDestino', '=', 'Ingreso.idAlmacenDestino')
                    ->on('Salida.idTipoConcepto', '=', 'Ingreso.idTipoConcepto')
                    ->on('Salida.DocumentoIdTipo', '=', 'Ingreso.DocumentoIdTipo')
                    ->on('Salida.idUsuario', '=', 'Ingreso.idUsuario')
                    ->whereRaw("(COALESCE(Salida.Observaciones, '') = COALESCE(Ingreso.Observaciones, ''))");
            })
            ->where('Ingreso.MovTipo', '=', 'E')
            ->where('Salida.MovTipo', '=', 'S')
            ->whereRaw('YEAR(Salida.fechaCreacion) = YEAR(Ingreso.fechaCreacion)')
            ->whereRaw('MONTH(Salida.fechaCreacion) = MONTH(Ingreso.fechaCreacion)')
            ->whereRaw('DAY(Salida.fechaCreacion) = DAY(Ingreso.fechaCreacion)')
            ->where(function ($query) {
                $query->whereRaw('TRY_CAST(Salida.DocumentoNumero AS BIGINT) = TRY_CAST(Ingreso.DocumentoNumero AS BIGINT)')
                    ->orWhereRaw('RTRIM(LTRIM(Salida.DocumentoNumero)) = RTRIM(LTRIM(Ingreso.DocumentoNumero))');
            })
            ->update(['NotaIngreso.MovOrigenNumero' => DB::raw('Salida.MovNumero')]);

    }
}
