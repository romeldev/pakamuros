<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesConfigComplicacionesTableSeeder;

class CreateDiabetesConfigComplicacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('DiabetesConfigComplicaciones', function (Blueprint $table) {
            $table->id();
            $table->string('Parametro');
            $table->json('Codigo');
        });

        $seeder = new DiabetesConfigComplicacionesTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DiabetesConfigComplicaciones');
    }
}
