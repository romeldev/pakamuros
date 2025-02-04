<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateEnfSubEscalaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfSubEscala', function (Blueprint $table) {
            $table->id('IdSubescala');
            $table->string('Descripcion');
            $table->unsignedBigInteger('IdEscala')->nullable();
            $table->foreign('IdEscala')
            ->references('Id') // Apunta al campo Id de EnfEscala
            ->on('EnfEscala')
            ->onDelete('set null');
        });

        // Insertar datos directamente después de la creación de la tabla
        DB::table('EnfSubEscala')->insert([
            ['Descripcion' => 'Escala de J. H. Downton', 'IdEscala' => 1],
            ['Descripcion' => 'Escala de Norton', 'IdEscala' => 1],
            ['Descripcion' => 'Escala de Humpty Dumpty', 'IdEscala' => 1],
            ['Descripcion' => 'Escala de Braden Q', 'IdEscala' => 1],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('EnfSubEscala');
    }
}
