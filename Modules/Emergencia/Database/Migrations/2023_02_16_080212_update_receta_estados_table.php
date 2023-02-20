<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRecetaEstadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('RecetaEstados', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('RecetaEstados', 'Color') ){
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
        Schema::connection('sigh')->table('RecetaEstados', function (Blueprint $table) {
            $table->dropColumn('Color');
        });
    }
}
