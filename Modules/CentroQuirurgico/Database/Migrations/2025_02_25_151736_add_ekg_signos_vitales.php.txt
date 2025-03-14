<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEkgSignosVitales extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_signos_vitales', function (Blueprint $table) {
          
            $table->string('Ekg', 50)->nullable(); // Si almacena texto
            $table->foreignId('IdTipoResíracion')->nullable();
            $table->tinyInteger('Pam')->nullable(); // Presión Arterial Media
            $table->decimal('Sc',5,2)->nullable(); // Nivel de CO2
            $table->decimal('Pvc', 5, 2)->nullable(); // Presión Venosa Central
            $table->tinyInteger('Biss')->nullable(); // Índice Bispectral (0-100)
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_signos_vitales', function (Blueprint $table) {
            $table->dropColumn('Ekg');
            $table->dropColumn('IdTipoResíracion');
            $table->dropColumn('Pam');
            $table->dropColumn('Sc');
            $table->dropColumn('Pvc');
            $table->dropColumn('Biss');
        });
    }
}
