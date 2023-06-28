<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\DisaTableSeeder;
use Modules\SISPRO\Models\Maestra\Disa;

class CreateMDisasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_disas', function (Blueprint $table) {
            $table->string('IdDisa')->primary();
            $table->string('Descripcion');

        });

        (new DisaTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_disas');
    }
}
