<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Farmacia\Models\SaldoDetallado;

class FillRegistroSanitarioInFarmSaldoDetallado extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $all = SaldoDetallado::all();
        foreach ($all as $saldo) {
            $reg = \Modules\Farmacia\Models\RegistroSanitarioView::where('IdProducto', $saldo->idProducto)
                ->whereLote($saldo->Lote)
                ->whereDate('FechaVencimiento', $saldo->FechaVencimiento->format('Y-m-d'))
                ->where('IdTipoSalidaBienInsumo', $saldo->IdTipoSalidaBienInsumo)
                ->first();
            if ($reg) {
                $saldo->RegistroSanitario = $reg->RegistroSanitario;
                $saldo->save();
            } else{
                $saldo->RegistroSanitario = 'S/R';
                $saldo->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        SaldoDetallado::query()->update(['RegistroSanitario' => null]);
    }
}
