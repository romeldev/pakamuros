<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFarmRegistrosSanitariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FarmRegistrosSanitarios', function (Blueprint $table) {
            $table->id();
            $table->string('Producto');
            $table->string('Rubro');

            // Campos farmacéuticos
            $table->string('Clasificacion')->nullable();
            $table->text('Composicion')->nullable();
            $table->string('CondicionVenta')->nullable();
            $table->string('ExpFormula')->nullable();
            $table->string('FormaFarmaceutica')->nullable();
            $table->string('Liberacion')->nullable();
            $table->text('Presentacion')->nullable();
            $table->string('ViasAdministracion')->nullable();

            // Campos comunes o específicos de dispositivos
            $table->string('Titular')->nullable();
            $table->string('CatTitular')->nullable();
            $table->string('Fabricante')->nullable();
            $table->string('Procedencia')->nullable();
            $table->string('PaisFabricacion')->nullable();
            $table->string('Representante')->nullable();

            $table->string('Estado')->nullable();
            $table->string('Situacion')->nullable();

            $table->string('RegistroSanitario')->index("FarmRegistroSanitario_idx")->nullable();
            $table->string('RegistroSanitarioAnterior')->nullable();

            $table->date('FechaAutorizacion')->nullable();
            $table->date('FechaVencimiento')->index("FarmFechaVencimiento_idx")->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FarmRegistrosSanitarios');
    }
}
