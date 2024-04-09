<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRegistroSanitarioToFarmSaldoDetalladoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmSaldoDetallado', function (Blueprint $table) {
            $table->string('RegistroSanitario', 50)->nullable()->after('IdTipoSalidaBienInsumo');
            $table->index('RegistroSanitario', 'idx_farmSaldoDetallado_RegistroSanitario');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('farmSaldoDetallado', function (Blueprint $table) {
            $table->dropIndex('idx_farmSaldoDetallado_RegistroSanitario');
            $table->dropColumn('RegistroSanitario');
        });
    }
}
