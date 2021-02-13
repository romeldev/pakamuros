<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterColumnNroDocumentoToOrdenesLaboratorioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('OrdenesLaboratorio', function (Blueprint $table) {
            $table->string('NroDocumento')->nullable()->change();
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
            $table->string('NroDocumento')->change();
        });
    }
}
