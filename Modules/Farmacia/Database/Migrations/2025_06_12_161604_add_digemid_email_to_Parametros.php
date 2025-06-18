<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddDigemidEmailToParametros extends Migration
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
            'Tipo' => 'DIGEMID',
            'Codigo' => 'EMAIL',
            'ValorTexto' => "pepapig@gmail.com",
            'Descripcion' => 'EMAIL QUE SE UTILIZARA EN EL ICI DIARIO'
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Parametro::query()
            ->where('Codigo', 'EMAIL')
            ->where('Tipo', 'DIGEMID')
            ->delete();
    }
}
