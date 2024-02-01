<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddClaveInterfazadoToPruebasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->string('ClaveInterfazado')->nullable()->after('DatosCombo');
            $table->index('ClaveInterfazado', 'IDX_ClaveInterfazado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->dropColumn('ClaveInterfazado');
            $table->dropIndex('IDX_ClaveInterfazado');
        });
    }
}
