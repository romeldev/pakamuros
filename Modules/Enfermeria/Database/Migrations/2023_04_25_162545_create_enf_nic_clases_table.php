<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\NicClaseTableSeeder;

class CreateEnfNicClasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_nic_clases', function (Blueprint $table) {
            $table->id('IdClase');
            $table->foreignId('IdCampo')->constrained('enf_nic_campos', 'IdCampo');
            $table->string('Nombre');
            $table->string('Codigo');
            $table->text('Descripcion')->nullable();
        });

        (new NicClaseTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_nic_clases');
    }
}
