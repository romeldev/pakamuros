<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnMuestraResultadoInCargaFua extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('CargaFua', function (Blueprint $table) {
            if(!Schema::hasColumn('CargaFua','MuestraResultado')){
                $table->boolean('MuestraResultado')->nullable();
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
        Schema::table('CargaFua', function (Blueprint $table) {
            if(Schema::hasColumn('CargaFua','MuestraResultado')){
                $table->dropColumn('MuestraResultado')->nullable();
            }        
        });
    }
}
