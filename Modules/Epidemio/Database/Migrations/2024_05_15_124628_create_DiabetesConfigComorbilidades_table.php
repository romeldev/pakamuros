<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesConfigComorbilidadesTableSeeder;

class CreateDiabetesConfigComorbilidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesConfigComorbilidades', function (Blueprint $table) {
            $table->id();
            $table->string('Parametro');
            $table->array('Codigo');
        });

        $seeder = new DiabetesConfigComorbilidadesTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DiabetesConfigComorbilidades');
    }
}
