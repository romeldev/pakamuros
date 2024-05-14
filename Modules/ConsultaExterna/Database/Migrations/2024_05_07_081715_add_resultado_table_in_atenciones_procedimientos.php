<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddResultadoTableInAtencionesProcedimientos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('atenciones_procedimientos', function (Blueprint $table) {
            if(!Schema::hasColumn('atenciones_procedimientos','Resultado')){
                $table->string('Resultado',50)->nullable();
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
        Schema::table('atenciones_procedimientos', function (Blueprint $table) {
            if(!Schema::hasColumn('atenciones_procedimientos','Resultado')){
                $table->dropColumn('Resultado')->nullable();
            }
        });
    }
}
