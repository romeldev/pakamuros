<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Database\Seeders\HisProfesionTableSeeder;

class CreateHisProfesionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('HisProfesiones', function (Blueprint $table) {
            $table->id('IdProfesion'); //his, susalud
            $table->foreignId('IdColegio')->nullable()->constrained('HisColegios', 'IdColegio');
            $table->string('Descripcion');
        });

        (new HisProfesionTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('HisProfesiones');
    }
}
