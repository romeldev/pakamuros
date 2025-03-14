<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRecetaDetalleUltimaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_RecetaDetalleUltima', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('IdReceta')->nullable();
            $table->decimal('DosisUnitaria',11,2)->nullable();
            $table->Integer('IdVia')->nullable()->default(1);
            $table->Integer('IdItem')->nullable()->default(1);
            $table->dateTime('FechaRegistro')->nullable();
            $table->Integer('Estado')->nullable()->default(1);
            

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIFfExists('cqx_RecetaDetalleUltima');
    }
}
