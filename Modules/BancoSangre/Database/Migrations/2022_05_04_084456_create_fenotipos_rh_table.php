<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFenotiposRhTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_fenotipos_rh', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->default(true);
        });
        DB::table('bs_fenotipos_rh')->insert([
            ['nombre' => 'Ce'],
            ['nombre' => 'CE'],
            ['nombre' => 'cE'],
            ['nombre' => 'CcE'],
            ['nombre' => 'CEe'],
            ['nombre' => 'CeEe'],
            ['nombre' => 'CeEeK'],
            ['nombre' => 'CeK'],
            ['nombre' => 'CEK'],
            ['nombre' => 'cEK'],
            ['nombre' => 'CcEK'],
            ['nombre' => 'CEeK'],
            ['nombre' => 'CcEeK'],
            ['nombre' => 'OBSERVACIONES'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_fenotipos_rh');
    }
}
