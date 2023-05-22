<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\NicCampoTableSeeder;

class CreateEnfNicCamposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_nic_campos', function (Blueprint $table) {
            $table->id('IdCampo');
            $table->string('Nombre');
            $table->text('Descripcion')->nullable();
        });

        (new NicCampoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_nic_campos');
    }
}
