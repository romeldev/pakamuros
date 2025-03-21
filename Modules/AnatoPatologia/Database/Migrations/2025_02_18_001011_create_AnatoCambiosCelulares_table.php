<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoCambiosCelularesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoCambiosCelulares', function (Blueprint $table) {
            $table->id('IdAnatoCambiosCelulares');
            $table->string('Descripcion')->nullable();
        });
        // Insertar datos directamente después de la creación de la tabla
        DB::connection('sigh')->table('AnatoCambiosCelulares')->insert([
            ['Descripcion' => 'Radiación'],//1
            ['Descripcion' => 'Atrofia'],//2
            ['Descripcion' => 'Inflamación (L) (M) (S)'],//3
            ['Descripcion' => 'DIU'],//4
            ['Descripcion' => 'Status de células glandulares post histerectomía'],//5
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoCambiosCelulares');
    }
}
