<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateRISCentrosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('RISCentros', function (Blueprint $table) {
            $table->id('IdCentro');
            $table->string('Nombre')->unique();

            $table->timestamps();
        });

        DB::connection('sigh')->table('RISCentros')->insert([
            'Nombre' => 'PER-JA Facility'
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('RISCentros');
    }
}
