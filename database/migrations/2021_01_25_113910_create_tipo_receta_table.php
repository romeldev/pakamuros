<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoRecetaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_tipo_receta', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('descripcion');
            $table->integer('estado');
        });

        $populate = [
            ["id" => 1, "descripcion" => "RECETA INTERNA", "estado" => 1],
            ["id" => 2, "descripcion" => "RECETA EXTERNA", "estado" => 1],
        ];

        foreach ($populate as $data)
        {
            $model = new \App\Models\Oxigeno\TipoReceta();
            $model->fill($data);
            $model->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_tipo_receta');
    }
}
