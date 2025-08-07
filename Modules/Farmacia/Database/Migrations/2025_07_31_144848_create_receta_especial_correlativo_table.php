<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Farmacia\Models\RecetaEspecialCorrelativo;

class CreateRecetaEspecialCorrelativoTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->create('RecetaEspecialCorrelativo', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Serie',12);
            $table->string('NumeroInicial',12);
            $table->string('NumeroFinal',12);
            $table->string('Correlativo',12);
        });

        RecetaEspecialCorrelativo::create([
            'Serie' => '001',
            'NumeroInicial' => '00050100',
            'NumeroFinal' => '00150100',
            'Correlativo' => '00050099',

        ]);
    }


    public function down()
    {
        Schema::connection('sigh')->dropIfExists('RecetaEspecialCorrelativo');
    }
}
