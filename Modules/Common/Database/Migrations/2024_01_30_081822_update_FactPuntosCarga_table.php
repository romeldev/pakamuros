<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFactPuntosCargaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FactPuntosCarga', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('FactPuntosCarga', 'GeneraOrdenMedica')) {
                $table->boolean('GeneraOrdenMedica')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FactPuntosCarga', function (Blueprint $table) {
            $table->dropColumn('GeneraOrdenMedica');
        });
    }
}
