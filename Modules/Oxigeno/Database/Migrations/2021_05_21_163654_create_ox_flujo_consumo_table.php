<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxFlujoConsumoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_flujo_consumo', function (Blueprint $table) {
            $table->id();
            $table->string('unidad_medida');
            $table->float('cantidad');
        });
        for ($i = 1; $i < 16; $i++) {
            DB::connection('sqlsrv')->table('ox_flujo_consumo')->insert(
                [
                    'unidad_medida'  => 'L/min',
                    'cantidad'       => $i
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_flujo_consumo');
    }
}
