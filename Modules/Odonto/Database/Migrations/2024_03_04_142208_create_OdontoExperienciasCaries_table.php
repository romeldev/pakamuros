<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Odonto\Models\ExperienciaCarie;

class CreateOdontoExperienciasCariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('OdontoExperienciasCaries', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->nullable();
            $table->boolean('activo')->default(true);
        });
        ExperienciaCarie::insert([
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
        Schema::dropIfExists('OdontoExperienciasCaries');
    }
}
