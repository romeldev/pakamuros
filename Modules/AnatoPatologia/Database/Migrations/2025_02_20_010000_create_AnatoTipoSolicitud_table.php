<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoTipoSolicitudTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoTipoSolicitud', function (Blueprint $table) {
            $table->id('IdTipoSolicitud');
            $table->string('Descripcion');
        });

        // Insertar datos directamente después de la creación de la tabla
        DB::connection('sigh')->table('AnatoTipoSolicitud')->insert([
            ['Descripcion' => 'BIOPSIAS Y PIEZAS QUIRÚRGICAS'],//1
            ['Descripcion' => 'ESTUDIO TRANSOPERATORIO - CONGELACIÓN'],//2
            ['Descripcion' => 'CITOLOGÍA CÉRVICO VAGINAL'],//3
            ['Descripcion' => 'CITOLOGÍA ESPECIAL - LÍQUIDOS'],//4
            ['Descripcion' => 'CITOLOGÍA ESPECIAL - BAAF'],//5
            ['Descripcion' => 'REVISIÓN DE LÁMINAS'],//6
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoTipoSolicitud');
    }
}
