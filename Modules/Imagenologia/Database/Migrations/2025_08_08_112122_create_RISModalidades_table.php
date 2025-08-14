<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateRISModalidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('RISModalidades', function (Blueprint $table) {
            $table->id('IdModalidad');
            $table->foreignId('IdCentro')->default(1)->constrained('RISCentros', 'IdCentro');
            $table->string('Nombre')->unique();
            $table->string('Sala')->nullable();
            $table->boolean('Activo')->default(true);
            $table->foreignId('IdTipoModalidad')->constrained('RISTiposModalidades', 'IdTipoModalidad');
            $table->string('TituloAE')->nullable();
            $table->boolean('DicomMWLCompatible')->default(true)->comment('Compatible con DICOM Modality Worklist');

            $table->timestamps();
        });

        DB::connection('sigh')->table('RISModalidades')->insert([
            ['Nombre' => 'ARCADIS ARCO C', 'Sala' => 'CENTRO QUIRURGICO', 'IdTipoModalidad' => 7, 'TituloAE' => 'ARCADISAV35214', 'DicomMWLCompatible' => true],
            ['Nombre' => 'D2RS 9090', 'Sala' => 'RX-2', 'IdTipoModalidad' => 11, 'TituloAE' => 'CXDI', 'DicomMWLCompatible' => true],
            ['Nombre' => 'DC-70EXP', 'Sala' => 'ECOGRAFIA 2', 'IdTipoModalidad' => 1, 'TituloAE' => 'DC-70EXP', 'DicomMWLCompatible' => true],
            ['Nombre' => 'DENSITOMETRO', 'Sala' => 'Densitometria', 'IdTipoModalidad' => 8, 'TituloAE' => 'STRATOS_DR', 'DicomMWLCompatible' => true],
            ['Nombre' => 'ECOGRAFIA2', 'Sala' => 'ECOGRAFIA 2', 'IdTipoModalidad' => 1, 'TituloAE' => 'ECO2', 'DicomMWLCompatible' => true],
            ['Nombre' => 'ECOGRAFO VINNO', 'Sala' => 'ECOGRAFIA', 'IdTipoModalidad' => 1, 'TituloAE' => 'VINNO', 'DicomMWLCompatible' => true],
            ['Nombre' => 'ECOGRAFO1', 'Sala' => 'ECOGRAFIA 1', 'IdTipoModalidad' => 1, 'TituloAE' => 'ECO1', 'DicomMWLCompatible' => true],
            ['Nombre' => 'MAMOGRAFO', 'Sala' => 'Mamografo', 'IdTipoModalidad' => 3, 'TituloAE' => 'YLFQ015537', 'DicomMWLCompatible' => true],
            ['Nombre' => 'POLYRAD S', 'Sala' => 'RX 1', 'IdTipoModalidad' => 9, 'TituloAE' => 'SEDECAL', 'DicomMWLCompatible' => true],
            ['Nombre' => 'RAYOS X RODABLE SIEMENS', 'Sala' => 'raY', 'IdTipoModalidad' => 12, 'TituloAE' => 'WORKLISTSCU', 'DicomMWLCompatible' => true],
            ['Nombre' => 'RAYOS X SAMSUNG', 'Sala' => 'Rayos X - 2', 'IdTipoModalidad' => 10, 'TituloAE' => 'Samsung', 'DicomMWLCompatible' => true],
            ['Nombre' => 'TOMOGRAFO SIEMENS', 'Sala' => 'Tomografía', 'IdTipoModalidad' => 2, 'TituloAE' => 'HRI_CTAWP92147', 'DicomMWLCompatible' => true],
            ['Nombre' => 'Z50', 'Sala' => 'GINECO', 'IdTipoModalidad' => 1, 'TituloAE' => 'Z50', 'DicomMWLCompatible' => true],
            ['Nombre' => 'UNKNOWN', 'Sala' => null, 'IdTipoModalidad' => 13, 'TituloAE' => null, 'DicomMWLCompatible' => false],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('RISModalidades');
    }
}
