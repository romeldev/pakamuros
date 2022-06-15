<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCalificacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_calificaciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 20)->unique();
            $table->string('color', 20)->nullable();
            $table->string('icon', 30)->nullable();
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });
        DB::table('bs_calificaciones')->insert(
            [
                ['nombre' => 'PENDIENTE', 'color'  => null, 'icon' => 'mdi-alert-decagram-outline'],
                ['nombre' => 'APTO', 'color' => 'success', 'icon' => null],
                ['nombre' => 'NO APTO TEMPORALMENTE', 'color' => 'warning', 'icon' => null],
                ['nombre' => 'NO APTO PERMANENTEMENTE', 'color' => 'warning', 'icon' => null],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_calificaciones');
    }
}
