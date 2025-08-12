<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRISProgramacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RISProgramaciones', function (Blueprint $table) {
            $table->id('IdProgramacion');
            $table->unsignedBigInteger('IdPaciente');
            $table->unsignedBigInteger('IdMedico')->nullable();
            $table->string('RazonMedico')->nullable();
            $table->foreignId('IdModalidad')->constrained('RISModalidades', 'IdModalidad');
            $table->unsignedBigInteger('IdServicio');
            $table->text('NotasProcedimiento')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RISProgramaciones');
    }
}
