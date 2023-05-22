<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableMarca extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_marca', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('descripcion');
            $table->integer('estado');
        });

        $populate = [
            ["descripcion" => "OTRO", "estado" => 1],
            ["descripcion" => "SIN MARCA", "estado" => 1],
        ];

        foreach ($populate as $data)
        {
            $marca = new \App\Models\Oxigeno\Marca();
            $marca->fill($data);
            $marca->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_marca');
    }
}
