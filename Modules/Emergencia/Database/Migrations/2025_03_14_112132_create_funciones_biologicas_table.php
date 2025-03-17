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
            $table->boolean('Multiple')->default(false);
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
            ['Descripcion' => 'Apetito', 'Multiple' => false],
            ['Descripcion' => 'Sed', 'Multiple' => false],
            ['Descripcion' => 'Orina', 'Multiple' => true ],
            ['Descripcion' => 'Deposición', 'Multiple' => true],
        ];
    }
}
