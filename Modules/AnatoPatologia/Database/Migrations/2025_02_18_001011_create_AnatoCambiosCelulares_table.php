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
            ['Descripcion' => 'Ninguno'],//1
            ['Descripcion' => 'Radiación'],//2
            ['Descripcion' => 'Atrofia'],//3
            ['Descripcion' => 'Inflamación (L) (M) (S)'],//4
            ['Descripcion' => 'DIU'],//5
            ['Descripcion' => 'Status de células glandulares post histerectomía'],//6
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoCambiosCelulares');
    }
}
