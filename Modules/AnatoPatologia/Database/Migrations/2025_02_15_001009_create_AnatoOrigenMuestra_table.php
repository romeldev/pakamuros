<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoOrigenMuestraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoOrigenMuestra', function (Blueprint $table) {
            $table->id('IdAnatoOrigenMuestra');
            $table->string('Descripcion')->nullable();
        });
        // Insertar datos directamente después de la creación de la tabla
        DB::connection('sigh')->table('AnatoOrigenMuestra')->insert([
            ['Descripcion' => 'Cérvix'],//1
            ['Descripcion' => 'Cúpula Vaginal'],//2
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoOrigenMuestra');
    }
}
