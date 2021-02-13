<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoMovimientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_tipo_movimiento', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->enum('tipo', ['E', 'S', 'C']);
            $table->string('descripcion');
            $table->integer('estado');
        });

        $populate = [
            ["id" => 1, "tipo" => "E","descripcion" => "ORDEN DE COMPRA", "estado" => 1],
            ["id" => 2, "tipo" => "E","descripcion" => "DONACIÓN", "estado" => 1],
            ["id" => 3, "tipo" => "E","descripcion" => "TRANSFERENCIA", "estado" => 1],
            ["id" => 4, "tipo" => "E","descripcion" => "PRODUCCIÓN", "estado" => 0],
            ["id" => 5, "tipo" => "S","descripcion" => "CONSUMO INTERNO", "estado" => 1],
            ["id" => 6, "tipo" => "S","descripcion" => "DONACIÓN", "estado" => 1],
            ["id" => 7, "tipo" => "S","descripcion" => "VENTA", "estado" => 1],
            ["id" => 8, "tipo" => "S","descripcion" => "TRANSFERENCIA", "estado" => 1],
            ["id" => 9, "tipo" => "C","descripcion" => "STOCK INICIAL", "estado" => 1],
            ["id" => 10,"tipo" => "C","descripcion" => "TRASLADO", "estado" => 1],
        ];

        foreach ($populate as $data)
        {
            $model = new \App\Models\Oxigeno\TipoMovimiento();
            $model->fill($data);
            $model->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_tipo_movimiento');
    }
}
