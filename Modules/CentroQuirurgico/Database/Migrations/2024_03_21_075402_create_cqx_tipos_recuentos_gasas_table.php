<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCqxTiposRecuentosGasasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_tipos_recuentos_gasas', function (Blueprint $table) {
            $table->id('IdTipoRecuentoGasa');
            $table->string("Descripcion")->nullable();
        });


        DB::unprepared('SET IDENTITY_INSERT cqx_tipos_recuentos_gasas ON');
        DB::table('cqx_tipos_recuentos_gasas')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_tipos_recuentos_gasas OFF');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_tipos_recuentos_gasas');
    }

    public function data()
    {
        return [
            [ 'IdTipoRecuentoGasa' => 1, 'Descripcion' => 'Completas' ],
            [ 'IdTipoRecuentoGasa' => 2, 'Descripcion' => 'Incompletas' ],
        ];
    }
}
