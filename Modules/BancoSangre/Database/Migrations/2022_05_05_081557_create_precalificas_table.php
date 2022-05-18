<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePrecalificasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_precalificaciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 20)->unique();
            $table->string('color', 20)->nullable();
            $table->string('icon', 30)->nullable();
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });
        DB::table('bs_precalificaciones')->insert(
            [
                ['nombre' => 'Pendiente', 'color'  => null, 'icon' => 'mdi-alert-decagram-outline'],
                ['nombre' => 'Apto', 'color' => 'success', 'icon' => null],
                ['nombre' => 'No Apto Temporal', 'color' => 'warning', 'icon' => null],
                ['nombre' => 'No Apto Permanente', 'color' => 'warning', 'icon' => null],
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
        Schema::dropIfExists('bs_precalificaciones');
    }
}
