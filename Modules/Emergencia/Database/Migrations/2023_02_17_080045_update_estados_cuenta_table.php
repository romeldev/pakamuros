<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateEstadosCuentaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('EstadosCuenta', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('EstadosCuenta', 'Color') ){
                $table->string('Color')->nullable();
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
        Schema::connection('sigh')->table('EstadosCuenta', function (Blueprint $table) {
            $table->dropColumn('Color');
        });
    }
}
