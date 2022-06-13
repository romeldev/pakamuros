<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTipoDonantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_tipos_donante', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 25)->unique();
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });

        DB::table('bs_tipos_donante')->insert(
            [
                ['nombre' => 'VOLUNTARIO'],
                ['nombre' => 'AUTÓLOGO'],
                ['nombre' => 'REPOSICIÓN'],
                ['nombre' => 'SANGRE TOTAL'],
                ['nombre' => 'AFÉRESIS'],
                ['nombre' => 'DEPOSITO'],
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
        Schema::dropIfExists('bs_tipos_donante');
    }
}
