<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIdentidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('identidades', function (Blueprint $table) {
            $table->id('IdIdentidad');
            $table->string('NroDocumento')->nullable();
            $table->string('DigitoVerificacion')->nullable();
            $table->string('ApellidoPaterno')->nullable();
            $table->string('ApellidoMaterno')->nullable();
            $table->string('ApellidoCasada')->nullable();
            $table->string('Nombres')->nullable();
            $table->string('CodUbiContDomi')->nullable();
            $table->string('CodUbiPaisDomi')->nullable();
            $table->string('CodUbiDepaDomi')->nullable();
            $table->string('CodUbiProvDomi')->nullable();
            $table->string('CodUbiDistDomi')->nullable();
            $table->string('ContDomi')->nullable();
            $table->string('PaisDomi')->nullable();
            $table->string('DepaDomi')->nullable();
            $table->string('ProvDomi')->nullable();
            $table->string('DistDomi')->nullable();
            $table->string('EstadoCivil')->nullable();
            $table->string('Sexo')->nullable();
            $table->string('CodUbiContNaci')->nullable();
            $table->string('CodUbiPaisNaci')->nullable();
            $table->string('CodUbiDepaNaci')->nullable();
            $table->string('CodUbiProvNaci')->nullable();
            $table->string('CodUbiDistNaci')->nullable();
            $table->string('ContNaci')->nullable();
            $table->string('PaisNaci')->nullable();
            $table->string('DepaNaci')->nullable();
            $table->string('ProvNaci')->nullable();
            $table->string('DistNaci')->nullable();
            $table->string('FechaNaci')->nullable();
            $table->string('NombrePadre')->nullable();
            $table->string('NombreMadre')->nullable();
            $table->string('FechaInscripcion')->nullable();
            $table->string('FechaExpedicion')->nullable();
            $table->string('Restriccion')->nullable();
            $table->string('prefijo_direccion')->nullable();
            $table->string('Direccion')->nullable();
            $table->string('NumeroDireccion')->nullable();
            $table->string('BlockChalet')->nullable();
            $table->string('Interior')->nullable();
            $table->string('Urbanizacion')->nullable();
            $table->string('Etapa')->nullable();
            $table->string('Manzana')->nullable();
            $table->string('Lote')->nullable();
            $table->string('PrefijoBlockChalet')->nullable();
            $table->string('PrefijoDepPisoInterior')->nullable();
            $table->string('PrefijoUrbCondResid')->nullable();
            $table->string('Reservado')->nullable();
            $table->text('Imagen')->nullable();
            $table->text('Firma')->nullable();
            $table->string('Provider')->nullable();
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
        Schema::dropIfExists('identidades');
    }
}
