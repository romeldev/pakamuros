<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\NocDominioTableSeeder;

class CreateEnfNocDominiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_noc_dominios', function (Blueprint $table) {
            $table->id('IdDominio');
            $table->string('Nombre');
            $table->text('Descripcion')->nullable();
        });

        (new NocDominioTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_noc_dominios');
    }
}
