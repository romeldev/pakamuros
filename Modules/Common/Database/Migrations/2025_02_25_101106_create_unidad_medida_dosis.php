<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateUnidadMedidaDosis extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->create('UnidadMedidaDosis', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Descripcion',80);
            $table->string('Abreviatura',10)->unique();
            $table->boolean('Activo')->default(true);
        });

        DB::connection('sigh')->table('UnidadMedidaDosis')->insert([
            ['Descripcion'=>'------', 'Abreviatura'=>'-', 'Activo'=>true],
            ['Descripcion'=>'Kilogramo', 'Abreviatura'=>'KG', 'Activo'=>true],
            ['Descripcion'=>'Gramo', 'Abreviatura'=>'GR', 'Activo'=>true],
            ['Descripcion'=>'Miligramo', 'Abreviatura'=>'MG', 'Activo'=>true],
            ['Descripcion'=>'Litro', 'Abreviatura'=>'LIT', 'Activo'=>true],
            ['Descripcion'=>'Mililitro', 'Abreviatura'=>'ML', 'Activo'=>true],
            ['Descripcion'=>'Gota', 'Abreviatura'=>'GOTA', 'Activo'=>true],
            ['Descripcion'=>'Microgota', 'Abreviatura'=>'MICROGOTA', 'Activo'=>true],

        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('UnidadMedidaDosis');
    }
}
