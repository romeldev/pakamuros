<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableTipoContenedor extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_tipo_contenedor', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('descripcion');
            $table->integer('produccion');
            $table->integer('estado');
        });

        $populate = [
            ["id" => 1,"descripcion" => "CILINDRO", "produccion" => 0,"estado" => 1],
            ["id" => 2,"descripcion" => "TANQUE CRIOGÉNICO", "produccion" => 0,"estado" => 1],
            ["id" => 3,"descripcion" => "ISOTANQUE", "produccion" => 0,"estado" => 1],
            ["id" => 4,"descripcion" => "PLANTA PRODUCTORA", "produccion" => 1,"estado" => 1],
            ["id" => 5,"descripcion" => "RED", "produccion" => 0,"estado" => 0],
        ];

        foreach ($populate as $data)
        {
            $tipoContenedor = new \App\Models\Oxigeno\TipoContenedor();
            $tipoContenedor->fill($data);
            $tipoContenedor->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_tipo_contenedor');
    }
}
