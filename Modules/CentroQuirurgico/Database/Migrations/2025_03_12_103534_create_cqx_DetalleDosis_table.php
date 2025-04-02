<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxDetalleDosisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_DetalleDosis', function (Blueprint $table) {
            $table->id('IdDetalleDOsis');
            $table->foreignId('IdReceta')->nullable();
            $table->decimal('Dosis',11,2)->nullable();
            $table->dateTime('FechaRegistro')->nullable();
            $table->Integer('Estado')->nullable()->default(1);
            $table->Integer('IdItem')->nullable()->default(1);
            $table->Integer('IdVia')->nullable()->default(1);
            

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIFfExists('cqx_DetalleDosis');
    }
}
