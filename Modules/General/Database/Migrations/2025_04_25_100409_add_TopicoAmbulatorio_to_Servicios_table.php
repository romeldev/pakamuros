<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTopicoAmbulatorioToServiciosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            if(!Schema::connection('sigh')->hasColumn('Servicios','TopicoAmbulatorio')){
                $table->boolean('TopicoAmbulatorio')->default(0);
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
        Schema::table('Servicios', function (Blueprint $table) {
            if(!Schema::connection('sigh')->hasColumn('Servicios','TopicoAmbulatorio')){
                $table->dropColumn('TopicoAmbulatorio');
            }
        });
    }
}
