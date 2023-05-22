<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\NocClaseTableSeeder;

class CreateEnfNocClasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_noc_clases', function (Blueprint $table) {
            $table->id('IdClase');
            $table->foreignId('IdDominio')->constrained('enf_noc_dominios', 'IdDominio');
            $table->string('Nombre');
            $table->string('Codigo');
            $table->text('Descripcion')->nullable();
        });

        (new NocClaseTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_noc_clases');
    }
}
