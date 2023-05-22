<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterColumnDireccionDomicilioToOrdenesLaboratorioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('OrdenesLaboratorio', function (Blueprint $table) {
            $table->string('DireccionDomicilio')->nullable()->change();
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
            $table->string('DireccionDomicilio')->change();
        });
    }
}
