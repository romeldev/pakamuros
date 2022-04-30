<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTiposDonanteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_tiposDonante', function (Blueprint $table) {
            $table->id();
            $table->string('tipoDonante', 25)->unique();
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });

        DB::table('bs_tiposDonante')->insert(
            [
                ['tipoDonante' => 'Voluntario'],
                ['nombre' => 'Autologo'],
                ['nombre' => 'Reposición']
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
        Schema::dropIfExists('bs_tiposDonante');
    }
}
