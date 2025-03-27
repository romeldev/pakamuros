<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class OptimizeAuditoriaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Auditoria', function (Blueprint $table) {
            $table->index('Tabla');
            $table->index(['Tabla', 'IdRegistro']);
            $table->index(['Tabla', 'IdEmpleado']);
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
            $table->dropIndex(['Tabla']);
            $table->dropIndex(['Tabla', 'IdRegistro']);
            $table->dropIndex(['Tabla', 'IdEmpleado']);
        });
    }
}
