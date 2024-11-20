<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddRecetaEsExternaToOrdenesLaboratorioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('OrdenesLaboratorio', function (Blueprint $table) {
            $table->boolean('EsExterna')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('OrdenesLaboratorio', function (Blueprint $table) {
            $table->dropColumn('EsExterna');
        });
    }
}
