<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\NivelConsAzucar;

class CreateCeOdontoNivelesConsAzucarTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_niveles_cons_azucar', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->nullable();
            $table->boolean('activo')->default(true);
        });
        NivelConsAzucar::insert([
            ['nombre' => 'No consume'],
            ['nombre' => 'Hasta 3v/día'],
            ['nombre' => '4v/día'],
            ['nombre' => 'Mayor a 4v/día'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_niveles_cons_azucar');
    }
}
