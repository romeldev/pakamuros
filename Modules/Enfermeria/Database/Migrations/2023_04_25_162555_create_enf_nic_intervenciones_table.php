<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\NicIntervencionTableSeeder;

class CreateEnfNicIntervencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_nic_intervenciones', function (Blueprint $table) {
            $table->id('IdIntervencion');
            $table->foreignId('IdClase')->constrained('enf_nic_clases', 'IdClase');
            $table->text('Codigo');
            $table->string('Nombre');
        });

        (new NicIntervencionTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_nic_intervenciones');
    }
}
