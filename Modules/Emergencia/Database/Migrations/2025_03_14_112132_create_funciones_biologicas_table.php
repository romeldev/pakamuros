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
            $table->string('Descripcion',100)->unique();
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
            ['Descripcion' => 'Apetito'],
            ['Descripcion' => 'Sed'],
            ['Descripcion' => 'Orina'],
            ['Descripcion' => 'Deposición '],
        ];
    }
}
