<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateFnbValoresTable extends Migration
{

    public function up()
    {
        Schema::create('FbValores', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedInteger('IdFuncionBiologica');
            $table->unsignedInteger('IdFbCategoria')->nullable();
            $table->string('Descripcion');
            $table->boolean('Activo')->default(true);

            $table->foreign('IdFuncionBiologica')->references('Id')->on('FuncionesBiologicas');
            $table->foreign('IdFbCategoria')->references('Id')->on('FbCategorias');

        });

        DB::table('FbValores')->insert($this->getData());
    }


    public function down()
    {
        Schema::dropIfExists('FbValores');
    }

    public function getData()
    {
        return [

            // apetito
            ['IdFuncionBiologica'=> 1, 'IdFbCategoria'=> null, 'Descripcion'=> 'Conservado (Normal)'],
            ['IdFuncionBiologica'=> 1, 'IdFbCategoria'=> null, 'Descripcion'=> 'Aumentado (Hiperfagia/Polifagia)'],
            ['IdFuncionBiologica'=> 1, 'IdFbCategoria'=> null, 'Descripcion'=> 'Disminuido (Hiporexia)'],
            ['IdFuncionBiologica'=> 1, 'IdFbCategoria'=> null, 'Descripcion'=> 'Ausente (Anorexia)'],
            ['IdFuncionBiologica'=> 1, 'IdFbCategoria'=> null, 'Descripcion'=> 'No evaluable'],

            // sed
            ['IdFuncionBiologica'=> 2, 'IdFbCategoria'=> null, 'Descripcion'=> 'Conservado (Normal)'],
            ['IdFuncionBiologica'=> 2, 'IdFbCategoria'=> null, 'Descripcion'=> 'Aumentado (Polidipsia)'],
            ['IdFuncionBiologica'=> 2, 'IdFbCategoria'=> null, 'Descripcion'=> 'Disminuido (Hipodipsia)'],
            ['IdFuncionBiologica'=> 2, 'IdFbCategoria'=> null, 'Descripcion'=> 'Ausente (Adipsia)'],
            ['IdFuncionBiologica'=> 2, 'IdFbCategoria'=> null, 'Descripcion'=> 'No evaluable'],

            // orina
            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 1, 'Descripcion'=> 'Normal (Eururia)'],
            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 1, 'Descripcion'=> 'Aumentado (Poliuria)'],
            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 1, 'Descripcion'=> 'Disminuido (Oliguria)'],
            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 1, 'Descripcion'=> 'Ausente (Anuria)'],

            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 2, 'Descripcion'=> 'Normal'],
            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 2, 'Descripcion'=> 'Aumentada (Poliuria)'],
            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 2, 'Descripcion'=> 'Disminuida'],

            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 3, 'Descripcion'=> 'Claro, amarillo, concentrado'],
            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 3, 'Descripcion'=> 'Hematuria (sangre en la orina)'],
            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 3, 'Descripcion'=> 'Disuria (dolor al orinar)'],
            ['IdFuncionBiologica'=> 3, 'IdFbCategoria'=> 3, 'Descripcion'=> 'Nicturia (orinar frecuentemente en la noche)'],

            //	Deposición 
            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 2, 'Descripcion'=> 'Normal'],
            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 2, 'Descripcion'=> 'Aumentada (Diarrea)'],
            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 2, 'Descripcion'=> 'Disminuida (Estreñimiento)'],

            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 4, 'Descripcion'=> 'Normal (Formada)'],
            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 4, 'Descripcion'=> 'Líquida'],
            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 4, 'Descripcion'=> 'Dura'],
            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 4, 'Descripcion'=> 'Pastosa'],

            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 5, 'Descripcion'=> 'Presencia de moco, sangre o grasa'],
            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 5, 'Descripcion'=> 'Esteatorrea (grasa en heces)'],
            ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 5, 'Descripcion'=> 'Melena (heces negras y alquitranosas por sangrado digestivo)'],

            // SUEÑO
            ['IdFuncionBiologica'=> 5, 'IdFbCategoria'=> null, 'Descripcion'=> 'Conservado'],
            ['IdFuncionBiologica'=> 5, 'IdFbCategoria'=> null, 'Descripcion'=> 'Somnoliento'],
            ['IdFuncionBiologica'=> 5, 'IdFbCategoria'=> null, 'Descripcion'=> 'Sopor'],
            ['IdFuncionBiologica'=> 5, 'IdFbCategoria'=> null, 'Descripcion'=> 'Coma'],
            ['IdFuncionBiologica'=> 5, 'IdFbCategoria'=> null, 'Descripcion'=> 'Coma profundo'],
            ['IdFuncionBiologica'=> 5, 'IdFbCategoria'=> null, 'Descripcion'=> 'No evaluable'],

        ];
    }
}
