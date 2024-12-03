<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdAreaTrabajoToEmpleados extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            $table->unsignedBigInteger('IdAreaTrabajo')->nullable(); // Agregar el campo IdAreaTrabajo
            $table->foreign('IdAreaTrabajo')->references('IdNodo')->on('organigrama')->onDelete('set null'); // Relación con Organigrama
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            $table->dropForeign(['IdAreaTrabajo']);
            $table->dropColumn('IdAreaTrabajo');
        });
    }
}
