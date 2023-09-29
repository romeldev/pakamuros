<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\EtniaTableSeeder;

class CreateMEtniasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_etnias', function (Blueprint $table) {
            $table->string('IdEtnia')->primary();
            $table->string('Descripcion');
            $table->text('OtraDenominacion')->nullable();
        });

        (new EtniaTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_etnias');
    }
}
