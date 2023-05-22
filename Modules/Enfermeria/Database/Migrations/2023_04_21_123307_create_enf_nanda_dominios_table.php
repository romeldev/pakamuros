<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\NandaDominioTableSeeder;

class CreateEnfNandaDominiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_nanda_dominios', function (Blueprint $table) {
            $table->id('IdDominio');
            $table->string('Nombre');
            $table->string('Descripcion')->nullable();
        });

        (new NandaDominioTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_nanda_dominios');
    }
}
