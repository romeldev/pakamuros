<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrganigramaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('Organigrama', function (Blueprint $table) {
            $table->id('IdNodo'); // Identificador único del nodo.
            $table->string('Nombre'); // Nombre del nodo.
            $table->foreignId('IdTipoArea')
                ->constrained('TipoArea', 'IdTipoArea') // Relación con TipoArea.
                ->cascadeOnDelete();
            $table->foreignId('IdPadre')
                ->nullable()
                ->constrained('Organigrama', 'IdNodo') // Relación recursiva.
                ->OnDelete('NO ACTION');
            $table->timestamps(); // Fechas de creación y actualización.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('Organigrama');
    }
}
