<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvProductosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_productos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('SEC_EJEC');
            $table->string('TIPO_BIEN', 1);
            $table->string('GRUPO_BIEN', 2);
            $table->string('CLASE_BIEN', 2);
            $table->string('FAMILIA_BIEN', 4);
            $table->string('ITEM_BIEN', 4);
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
        Schema::dropIfExists('inv_productos');
    }
}
