<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmCentrosCostoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_centros_costo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->default(true);
            $table->unsignedBigInteger('empleado_id');
            $table->dateTime('fecha_reg',0)->useCurrent();
            $table->dateTime('fecha_act')->nullable();
        });

        DB::table('alm_centros_costo')->insert(
            [
                'nombre'      => 'NINGUNO',
                'estado'      => false,
                'empleado_id' => 738
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_centros_costo');
    }
}
