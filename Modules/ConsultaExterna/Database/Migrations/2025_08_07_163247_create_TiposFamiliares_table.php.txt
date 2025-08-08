<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTiposFamiliaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TiposFamiliares', function (Blueprint $table) {
            $table->id('IdTipoFamiliar');
            $table->string('Descripcion')->nullable();
        });
        DB::table('TiposFamiliares')->insert([
            ['Descripcion' => 'Padre'],
            ['Descripcion' => 'Madre'],
            ['Descripcion' => 'Hermano'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('TiposFamiliares');
    }
}
