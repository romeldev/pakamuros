<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCajaComprobanteDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('CajaComprobanteDetalles', function (Blueprint $table) {
            $table->id('IdComprobanteDetalle');
            $table->unsignedBigInteger('IdComprobantePago');
            $table->char('Tipo', 1);
            $table->unsignedBigInteger('IdProducto');
            $table->unsignedInteger('Cantidad');
            $table->decimal('PrecioUnitario', 10, 2);
            $table->decimal('SubTotal', 10, 2);
            $table->decimal('Descuento', 10, 2);
            $table->decimal('Total', 10, 2);
            $table->unsignedInteger('IdUsuarioCreacion');
            $table->timestamps();
        });

        $this->restoreData();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('CajaComprobanteDetalles');
    }

    public function restoreData(){
        ini_set('memory_limit', '-1');
        set_time_limit(0);
        $records = Modules\Caja\Models\CajaComprobantePago::query()
            // ->limit(10000)
            ->whereDoesntHave('DetallesPago')
            ->orderBy('FechaCobranza', 'desc')
            ->get();

        foreach ($records as $record) {
            $detalles = $record->detalles;
            $newDetalles = collect([]);
            //DETAILS
            foreach ($detalles as $key => $row) {
                $Cantidad = $row->Cantidad ?? $row->cantidad;
                $PrecioUni = $row->PrecioUnitario;
                $SubTotal = $Cantidad * $PrecioUni;
                $newDetalles->push(new Modules\Caja\Models\ComprobanteDetalle([
                    'IdComprobantePago' => $record->IdComprobantePago,
                    'Tipo' => $record->EsFArmacia ? 'B' : 'S',
                    'IdProducto' => $row->idProducto ?? $row->IdProducto,
                    'Cantidad' => $Cantidad,
                    'PrecioUnitario' => $PrecioUni,
                    'SubTotal' => $SubTotal,
                    'Descuento' => 0,
                    'Total' => $SubTotal,
                    'IdUsuarioCreacion' => $row->IdCajero,
                ]));
            }
            $record->DetallesPago()->saveMany($newDetalles);
        }
    }
}
