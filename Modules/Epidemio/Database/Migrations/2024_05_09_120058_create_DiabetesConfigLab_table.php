<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesConfigLabTableSeeder;

class CreateDiabetesConfigLabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesConfigLab', function (Blueprint $table) {
            $table->id();
            $table->string('Parametro');
            $table->string('Codigo');
        });

        $seeder = new DiabetesConfigLabTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DiabetesConfigLab');
    }
}
