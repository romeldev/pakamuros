<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddUniqueIndexToTableUpsDepartamentohospital extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('UpsDepartamentosHospital', function (Blueprint $table) {
            $table->unique(['IdUps','IdDepartamentosHospital' ]); // Clave única
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('UpsDepartamentosHospital', function (Blueprint $table) {
            $table->dropUnique(['IdUps','IdDepartamentosHospital']); // Eliminar clave única si se revierte la migración
        });
    }
}
