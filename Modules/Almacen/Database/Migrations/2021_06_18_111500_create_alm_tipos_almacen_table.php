<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmTiposAlmacenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_tipos_almacen', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
        });
        DB::table('alm_tipos_almacen')->insert(
            [
                ['nombre' => 'PRINCIPAL'],
                ['nombre' => 'DISTRIBUIDOR'],
                ['nombre' => 'CONSUMIDOR'],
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
        Schema::dropIfExists('alm_tipos_almacen');
    }
}
