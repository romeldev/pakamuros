<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddGeneraOrdenTerapiaToServiciosTable extends Migration
{
    public function up()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            // Verifica si la columna NO existe antes de crearla
            if (!Schema::connection('sigh')->hasColumn('Servicios', 'GeneraOrdenTerapia')) {
                $table->boolean('GeneraOrdenTerapia')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            // Verifica si la columna existe antes de eliminarla
            if (Schema::connection('sigh')->hasColumn('Servicios', 'GeneraOrdenTerapia')) {
                $table->dropColumn('GeneraOrdenTerapia');
            }
        });
    }
}
