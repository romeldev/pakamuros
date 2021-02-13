<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableTipoPropietario extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_tipo_propietario', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('descripcion');
            $table->integer('estado');
        });

        $populate = [
            ["id" => 1,"descripcion" => "EESS", "estado" => 1],
            ["id" => 2,"descripcion" => "Proveedor", "estado" => 1],
            ["id" => 3,"descripcion" => "Paciente", "estado" => 1],
            ["id" => 4,"descripcion" => "Externo", "estado" => 1],
        ];

        foreach ($populate as $data)
        {
            $tipoPropietario = new \App\Models\Oxigeno\TipoPropietario();
            $tipoPropietario->fill($data);
            $tipoPropietario->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_tipo_propietario');
    }
}
