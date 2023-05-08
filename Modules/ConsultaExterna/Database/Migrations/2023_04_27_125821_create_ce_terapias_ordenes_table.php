<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeTerapiasOrdenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_terapias_ordenes', function (Blueprint $table) {
            $table->id('IdOrden');
            $table->foreignId('IdPlan')->constrained('ce_terapias_planes', 'IdPlan');
            $table->foreignId('IdTerapia')->constrained('ce_terapias', 'IdTerapia');
            $table->integer('Cantidad');
            $table->integer('Estado')->nullable();
            $table->integer('Evolucion')->nullable();
            $table->text('Observacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_terapias_ordenes');
    }
}
