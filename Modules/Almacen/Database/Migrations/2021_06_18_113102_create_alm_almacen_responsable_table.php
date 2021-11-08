<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmAlmacenResponsableTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_almacen_responsable', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('almacen_id');
            $table->unsignedBigInteger('empleado_id');
            $table->foreign('almacen_id')->references('id')->on('alm_almacenes');
        });
        DB::table('alm_almacen_responsable')->insert(
            [
                'almacen_id'  => 1,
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
        Schema::dropIfExists('alm_almacen_responsable');
    }
}
