<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePermanenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permanencias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 20)->unique();
            $table->string('abreviatura', 7)->unique();
            $table->boolean('estado')->default(true);
        });
        DB::table('permanencias')->insert(
            [
                ['nombre' => 'Años', 'abreviatura' => 'A'],
                ['nombre' => 'Mes', 'abreviatura' => 'M'],
                ['nombre' => 'Dias', 'abreviatura' => 'D'],
                ['nombre' => 'Horas', 'abreviatura' => 'H'],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('permanencias');
    }
}
