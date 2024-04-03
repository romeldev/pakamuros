<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCqxTiposDrenajeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_tipos_drenaje', function (Blueprint $table) {
            $table->id('IdTipoDrenaje');
            $table->string("Descripcion")->nullable();
        });


        DB::unprepared('SET IDENTITY_INSERT cqx_tipos_drenaje ON');
        DB::table('cqx_tipos_drenaje')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_tipos_drenaje OFF');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_tipos_drenaje');
    }

    public function data()
    {
        return [
            [ 'IdTipoDrenaje' => 1, 'Descripcion' => 'Tabular' ],
            [ 'IdTipoDrenaje' => 2, 'Descripcion' => 'Laminar' ],
            [ 'IdTipoDrenaje' => 3, 'Descripcion' => 'Mixto' ],
            [ 'IdTipoDrenaje' => 4, 'Descripcion' => 'Otros' ],
        ];
    }
}
