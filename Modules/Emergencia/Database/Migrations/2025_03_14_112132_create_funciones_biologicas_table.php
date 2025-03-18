<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateFuncionesBiologicasTable extends Migration
{

    public function up()
    {
        Schema::create('FuncionesBiologicas', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Descripcion',80);
            $table->string('Value',80)->unique();
            $table->boolean('Multiple')->default(false);
            $table->boolean('TieneValores')->default(false);
            $table->boolean('Activo')->default(true);
        });

        DB::table('FuncionesBiologicas')->insert($this->getData());


    }

    public function down()
    {
        Schema::dropIfExists('FuncionesBiologicas');
    }

    public function getData(){
        return [
            ['Descripcion' => 'Apetito', 'Value'=> 'Apetito', 'Multiple' => false, 'TieneValores'=> true],
            ['Descripcion' => 'Sed', 'Value'=> 'Sed', 'Multiple' => false , 'TieneValores'=> true],
            ['Descripcion' => 'Orina', 'Value'=> 'Orina', 'Multiple' => true, 'TieneValores'=> true ],
            ['Descripcion' => 'Deposición', 'Value'=> 'Deposicion', 'Multiple' => true, 'TieneValores'=> true],
            ['Descripcion' => 'Extra', 'Value'=> 'Extra', 'Multiple' => false, 'TieneValores'=> false],
        ];
    }
}
