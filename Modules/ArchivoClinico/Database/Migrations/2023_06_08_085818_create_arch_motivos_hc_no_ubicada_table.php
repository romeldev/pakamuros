<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateArchMotivosHcNoUbicadaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arch_motivos_hc_no_ubicada', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion')->unique();
            $table->unsignedBigInteger('empleado_id')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        DB::table('arch_motivos_hc_no_ubicada')->insert([

        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('arch_motivos_hc_no_ubicada');
    }
}
