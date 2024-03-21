<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Odonto\Models\Condicion;

class AlterGiroversionCondicion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Condicion::where('clave', 'giroversion')->update(['clave' => 'giroversion_der', 'nombre' => 'GIROVERSION (DER)➜']);
        Condicion::create([
            'nombre' => 'GIROVERSION (IZQ)⬅',
            'clave' => 'giroversion_izq',
            'no_seccion' => true,
            'mixed' => true,
            'activo' => false,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Condicion::where('clave', 'giroversion_der')->update(['clave' => 'giroversion', 'nombre' => 'GIROVERSION']);
        Condicion::where('clave', 'giroversion_izq')->delete();
    }
}
