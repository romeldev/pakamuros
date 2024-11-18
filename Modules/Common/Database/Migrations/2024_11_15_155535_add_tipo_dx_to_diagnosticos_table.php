<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoDxToDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Diagnosticos', function (Blueprint $table) {
            $table->integer('TipoDx')->nullable(); // Agrega la columna como int y permite valores null
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Diagnosticos', function (Blueprint $table) {
            $table->dropColumn('TipoDx'); // Elimina la columna al hacer rollback
        });
    }
}
