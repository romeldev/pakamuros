<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateLibEtiquetasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('LibEtiquetas', function (Blueprint $table) {
            $table->id('IdEtiqueta');
            $table->string('Nombre');
            $table->boolean('Estado')->default(true);
        });
        DB::table('LibEtiquetas')->insert([
            ['Nombre' => 'Medicina'],
            ['Nombre' => 'Pediatría'],
            ['Nombre' => 'Cirugía'],
            ['Nombre' => 'Oncología'],
            ['Nombre' => 'Ginecología'],
            ['Nombre' => 'Obstetricia'],
            ['Nombre' => 'Salud pública'],
            ['Nombre' => 'Administración en Salud'],
            ['Nombre' => 'Ciencias básicas'],
            ['Nombre' => 'Enfermería'],
            ['Nombre' => 'Psicología'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('LibEtiquetas');
    }
}
