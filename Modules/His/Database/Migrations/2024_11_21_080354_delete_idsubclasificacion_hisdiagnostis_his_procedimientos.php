<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteIdsubclasificacionHisdiagnostisHisProcedimientos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('HisProcedimientos', function (Blueprint $table) {
            $table->dropColumn('IdSubclasificacionDx');
        });
        Schema::table('HisDiagnosticos', function (Blueprint $table) {
            $table->dropColumn('IdSubclasificacionDx');
        });
    }

    public function down()
    {
        Schema::table('HisProcedimientos', function (Blueprint $table) {
            $table->unsignedBigInteger('IdSubclasificacionDx')->nullable();
        });
        
        Schema::table('HisDiagnosticos', function (Blueprint $table) {
            $table->unsignedBigInteger('IdSubclasificacionDx')->nullable();
        });
    }
}
