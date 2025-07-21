<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdproductoAndPrecioToNombreTabla extends Migration
{
    public function up()
    {
        Schema::table('reh_ordenes_procedimientos', function (Blueprint $table) {
            $table->unsignedBigInteger('IdProducto')->nullable();
            $table->decimal('Precio', 10, 2)->nullable();
        });
    }

    public function down()
    {
        Schema::table('reh_ordenes_procedimientos', function (Blueprint $table) {
            $table->dropColumn(['IdProducto', 'Precio']);
        });
    }
}
