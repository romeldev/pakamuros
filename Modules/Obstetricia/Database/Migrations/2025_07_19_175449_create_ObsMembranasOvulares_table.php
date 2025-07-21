<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsMembranasOvularesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsMembranasOvulares', function (Blueprint $table) {
              $table->id('IdMembrana');
              $table->string('Descripcion')->nullable();
        });
         DB::table('ObsMembranasOvulares')->insert([
            ['Descripcion' => 'Integras'],
            ['Descripcion' => 'Rotas'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsMembranasOvulares');
    }
}
