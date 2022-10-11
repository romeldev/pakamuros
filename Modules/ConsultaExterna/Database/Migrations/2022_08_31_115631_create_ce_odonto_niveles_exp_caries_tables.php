<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\NivelExpCaries;

class CreateCeOdontoNivelesExpCariesTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_niveles_exp_caries', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->nullable();
            $table->boolean('activo')->default(true);
        });
        NivelExpCaries::insert([
            ['nombre' => 'Menor a 2 superficies cariadas'],
            ['nombre' => '2 a 6 superficies cariadas'],
            ['nombre' => 'Mayor a 6 superficies cariadas'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_niveles_exp_caries');
    }
}
