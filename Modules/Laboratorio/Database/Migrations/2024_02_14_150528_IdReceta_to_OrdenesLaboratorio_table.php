<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class IdRecetaToOrdenesLaboratorioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('OrdenesLaboratorio', 'IdReceta')) {
            Schema::table('OrdenesLaboratorio', function (Blueprint $table) {
                $table->integer('IdReceta')->nullable()->after('IdPaciente');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('OrdenesLaboratorio', 'IdReceta')) {
            Schema::table('OrdenesLaboratorio', function (Blueprint $table) {
                $table->dropColumn('IdReceta');
            });
        }
    }
}
