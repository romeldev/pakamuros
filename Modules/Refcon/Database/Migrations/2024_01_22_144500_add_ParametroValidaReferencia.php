<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;
use PhpParser\Builder\Param;

class addParametroValidaReferencia extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $parametro = Parametro::where([
            'Tipo' => 'ADMISION',
            'Codigo' => 'VALIDA_REFERENCIA',
        ])->first();

        if($parametro==null){
            Parametro::create([
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1,
                'Tipo' => 'ADMISION',
                'Codigo' => 'VALIDA_REFERENCIA',
                'ValorTexto' => 1,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        dd('down valida referencia');
        
        Parametro::where([
            'Tipo' => 'ADMISION',
            'Codigo' => 'VALIDA_REFERENCIA',
        ])->delete();
    }
}
