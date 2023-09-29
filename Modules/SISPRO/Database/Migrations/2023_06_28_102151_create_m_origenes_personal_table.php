<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\OrigenPersonalTableSeeder;

class CreateMOrigenesPersonalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_origenes_personal', function (Blueprint $table) {
            $table->id('IdOrigenPersonal');
            $table->string('Descripcion');
        });

        (new OrigenPersonalTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_origenes_personal');
    }
}
