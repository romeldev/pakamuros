<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Refcon\Database\Seeders\TipoSeguroTableSeeder;

class CreateRefTiposSeguroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposSeguro', function (Blueprint $table) {
            $table->string('IdTipoSeguro');
            $table->string('Descripcion');
            $table->foreignId('IdAseguradora')->constrained('RefAseguradoras', 'IdAseguradora');
            $table->primary('IdTipoSeguro');
        });

        (new TipoSeguroTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefTiposSeguro');
    }
}
