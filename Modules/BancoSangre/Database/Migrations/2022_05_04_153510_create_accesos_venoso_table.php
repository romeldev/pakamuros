<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAccesosVenosoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_accesos_venosos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->default(true);
        });
        DB::table('bs_accesos_venosos')->insert(
            [
                ['nombre' => 'Braz. Dere.'],
                ['nombre' => 'Braz. Izq.'],
                ['nombre' => 'Ambos Braz.'],
                ['nombre' => 'Ninguno'],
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
        Schema::dropIfExists('bs_accesos_venosos');
    }
}
