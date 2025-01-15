<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefUnidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefUnidades', function (Blueprint $table) {
            $table->string('Codigo', 2);
            $table->string('Descripcion');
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
        Schema::dropIfExists('RefUnidades');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefUnidades ON');
        DB::table('RefUnidades')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefUnidades OFF');
    }

    public function data()
    {
        return [
            [
                "Codigo" => "31",
                "Descripcion" => "DÍA"
            ],
            [
                "Codigo" => "81",
                "Descripcion" => "HORA"
            ],
            [
                "Codigo" => "82",
                "Descripcion" => "MES"
            ],
            [
                "Codigo" => "83",
                "Descripcion" => "AÑO"
            ],
            [
                "Codigo" => "84",
                "Descripcion" => "MINUTO"
            ],
            [
                "Codigo" => "85",
                "Descripcion" => "SEGUNDO"
            ],
        ];
    }
}
