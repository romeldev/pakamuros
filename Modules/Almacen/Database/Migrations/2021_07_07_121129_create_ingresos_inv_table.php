<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIngresosInvTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_ingresos_inv', function (Blueprint $table) {
            $table->id();
            $table->string('ano_eje');
            $table->string('pecosa');
            $table->unsignedInteger('inventario_id');
            $table->unsignedInteger('empleado_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_ingresos_inv');
    }
}
