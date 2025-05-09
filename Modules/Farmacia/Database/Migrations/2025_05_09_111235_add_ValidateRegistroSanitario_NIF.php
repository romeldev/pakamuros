<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddValidateRegistroSanitarioNIF extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Parametro::create([
            'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1,
            'Tipo' => 'FARMACIA',
            'Codigo' => 'NIF_VALIDAR_REG_SANITARIO',
            'ValorTexto' => 1,
            'Descripcion' => 'Validar registro sanitario en NIF se encuentre en DIGEMID',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Parametro::where([
            'Tipo' => 'FARMACIA',
            'Codigo' => 'NIF_VALIDAR_REG_SANITARIO',
        ])->delete();
    }
}
