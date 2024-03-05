<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Odonto\Models\Oclusion;

class CreateOdontoOclusionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('OdontoOclusiones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('activo')->default(true);
        });
        Oclusion::insert([
            ['nombre' => 'TIPO I',],
            ['nombre' => 'TIPO II',],
            ['nombre' => 'TIPO III',],
            ['nombre' => 'BISBIS',],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('OdontoOclusiones');
    }
}
