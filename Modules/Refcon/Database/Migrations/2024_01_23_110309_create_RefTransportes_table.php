<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTransportesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTransportes', function (Blueprint $table) {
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
        Schema::dropIfExists('RefTiposTransporte');

        Schema::dropIfExists('RefTransportes');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefTransportes ON');
        DB::table('RefTransportes')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefTransportes OFF');
    }

    public function data()
    {
        return [
            [
                "Codigo" => "A",
                "Descripcion" => "AEREO"
            ],
            [
                "Codigo" => "F",
                "Descripcion" => "FLUVIAL"
            ],
            [
                "Codigo" => "M",
                "Descripcion" => "MARITIMO"
            ],
            [
                "Codigo" => "T",
                "Descripcion" => "TERRESTRE"
            ]
        ];
    }
}
