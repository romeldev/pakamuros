<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\NandaClaseTableSeeder;

class CreateEnfNandaClasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_nanda_clases', function (Blueprint $table) {
            $table->id('IdClase');
            $table->foreignId('IdDominio')->constrained('enf_nanda_dominios', 'IdDominio');
            $table->string('Nombre');
            $table->text('Descripcion')->nullable();
        });

        (new NandaClaseTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_nanda_clases');
    }
}
