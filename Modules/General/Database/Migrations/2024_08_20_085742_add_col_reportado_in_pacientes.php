<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColReportadoInPacientes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            if(!Schema::connection('sigh')->hasColumn('Pacientes','Reportado')){
                $table->boolean('Reportado')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            if(Schema::connection('sigh')->hasColumn('Pacientes','Reportado')){
                $table->dropColumn('Reportado');
            }
        });
    }
}
