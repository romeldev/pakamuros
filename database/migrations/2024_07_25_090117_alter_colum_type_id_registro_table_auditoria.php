<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;


class AlterColumTypeIdRegistroTableAuditoria extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Auditoria', function (Blueprint $table) {
            $table->bigInteger('IdRegistro')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Auditoria', function (Blueprint $table) {
            $table->integer('IdRegistro')->change();
        });
    }
}
