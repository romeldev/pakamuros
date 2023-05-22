<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateEstadosCamaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('EstadosCama', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('EstadosCama', 'Color') ){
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
        Schema::connection('sigh')->table('EstadosCama', function (Blueprint $table) {
            $table->dropColumn('Color');
        });
    }
}
