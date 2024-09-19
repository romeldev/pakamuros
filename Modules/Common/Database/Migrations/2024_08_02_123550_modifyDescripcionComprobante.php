<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ModifyDescripcionComprobante extends Migration
{
    public function up()
    {
        Schema::connection('sigh')->table('CajaTiposComprobante', function (Blueprint $table) {

            // Luego, modifica el campo para que sea autoincrementable
            $table->string('Descripcion', 50)->change();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('CajaTiposComprobante', function (Blueprint $table) {
            // Revertir el campo a su estado original si es necesario
            $table->char('Descripcion', 20)->change();
        });
    }
}
