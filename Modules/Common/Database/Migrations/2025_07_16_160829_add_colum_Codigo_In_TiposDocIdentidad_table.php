<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumCodigoInTiposDocIdentidadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
            $table->string('Codigo')->nullable()->after('Descripcion'); // Crea despues de 'Descripcion'
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('TiposDocIdentidad', function (Blueprint $table) {
            $table->dropColumn('Codigo');
        });
    }
}

