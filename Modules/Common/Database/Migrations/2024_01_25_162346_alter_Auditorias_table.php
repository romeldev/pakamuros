<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterAuditoriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Auditorias', function (Blueprint $table){
            $table->index('IdAuditoria');
            $table->index('IdEmpleado');
            $table->index('IdReferencial');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Auditorias', function (Blueprint $table){
            $table->dropIndex('IdAuditoria');
            $table->dropIndex('IdEmpleado');
            $table->dropIndex('IdReferencial');
        });
    }
}
