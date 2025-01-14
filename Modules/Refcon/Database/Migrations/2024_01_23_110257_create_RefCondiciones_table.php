<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefCondicionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefCondiciones', function (Blueprint $table) {
            $table->string('Codigo');
            $table->string('Descripcion');
            $table->string('Tipo', 2);
            $table->primary('Codigo');
        });
        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefCondicionesPacienteCon');
        Schema::dropIfExists('RefCondicionesPacienteRef');
        Schema::dropIfExists('RefCondiciones');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefCondiciones ON');
        DB::table('RefCondiciones')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefCondiciones OFF');
    }

    public function data()
    {
        return [
            [
                'Codigo' => 'E',
                'Descripcion' => 'ESTABLE',
                'Tipo' => 'R',
            ],
            [
                'Codigo' => 'G',
                'Descripcion' => 'GRAVE',
                'Tipo' => 'R',
            ],
            [
                'Codigo' => 'M',
                'Descripcion' => 'MAL ESTADO',
                'Tipo' => 'R',
            ],

            // contrareferencia
            [
                "Codigo" => "AA",
                "Descripcion" => "ATENDIDO POR APOYO AL DIAGNOSTICO",
                'Tipo' => 'C',
            ],
            [
                "Codigo" => "C",
                "Descripcion" => "CURADO",
                'Tipo' => 'C',
            ],
            [
                "Codigo" => "D",
                "Descripcion" => "DESERCION",
                'Tipo' => 'C',
            ],
            [
                "Codigo" => "F",
                "Descripcion" => "FALLECIDO",
                'Tipo' => 'C',
            ],
            [
                "Codigo" => "ME",
                "Descripcion" => "MEJORADO",
                'Tipo' => 'C',
            ],
            [
                "Codigo" => "RV",
                "Descripcion" => "RETIRO VOLUNTARIO",
                'Tipo' => 'C',
            ],
        ];
    }
}
