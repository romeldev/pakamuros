<?php

use App\Models\Procedencia;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateServiciosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*
        Schema::create('Servicios', function (Blueprint $table) {
            $table->bigIncrements('IdServicio');
            $table->String('Descripcion');
            $table->unsignedBigInteger('IdProcedencia');

            $table->foreign('IdProcedencia')->references('IdProcedencia')->on('Procedencias')->onDelete('cascade')->onUpdate('cascade');
        });
        //Procedencias
        $procedencias = [['Descripcion' => 'EMERGENCIA'], ['Descripcion' => 'HOSPITALIZACION'], ['Descripcion' => 'CONSULTORIO_EXTERNO'], ['Descripcion' => 'ADMISION']];
        //Servicios
        $EMERGENCIA = [
            ['Descripcion' => 'Topico Adulto'],
            ['Descripcion' => 'Topico niño'],
            ['Descripcion' => 'Topico Gineco - Obstetricia'],
            ['Descripcion' => 'Observación Varones'],
            ['Descripcion' => 'Observación Mujeres'],
            ['Descripcion' => 'Observación Niño'],
            ['Descripcion' => 'Trauma Shock'],
            ['Descripcion' => 'Triaje COVID'],
            ['Descripcion' => 'Observación Varones COVID19'],
            ['Descripcion' => 'Observación Mujeres COVID19'],
            ['Descripcion' => 'Observación Niño COVID19'],
        ];
        $HOSPITALIZACION = [
            ['Descripcion' => 'Medicina'],
            ['Descripcion' => 'Gineco - Obstetricia'],
            ['Descripcion' => 'Neonatologia'],
            ['Descripcion' => 'Pediatria'],
            ['Descripcion' => 'Cirugia'],
            ['Descripcion' => 'Medicina COVID19'],
            ['Descripcion' => 'Gineco - Obstetricia COVID19'],
            ['Descripcion' => 'Pediatria COVID19'],
            ['Descripcion' => 'Cirugia COVID19'],
        ];
        $CONSULTORIO_EXTERNO = [
            ['Descripcion' => 'C. Medicina interna 1'],
            ['Descripcion' => 'C. Medicina interna 2'],
            ['Descripcion' => 'C. Cardiologia'],
            ['Descripcion' => 'C. Neurologia'],
            ['Descripcion' => 'C. Neumonia'],
            ['Descripcion' => 'C. Psiquiatria'],
            ['Descripcion' => 'C. Psicología'],
            ['Descripcion' => 'C. Reumatologia'],
            ['Descripcion' => 'C. Oftalmología'],
            ['Descripcion' => 'C. Otorrinolaringología'],
            ['Descripcion' => 'C. Traumatología'],
            ['Descripcion' => 'C. Gastroenterología'],
            ['Descripcion' => 'C. Urología'],
            ['Descripcion' => 'C. Telemedicina'],
            ['Descripcion' => 'Topico Inyectable'],
            ['Descripcion' => 'C. Obstetricia 1'],
            ['Descripcion' => 'C. Obstetricia 2'],
            ['Descripcion' => 'C. Obstetricia 3'],
            ['Descripcion' => 'C. Pediatria 01'],
            ['Descripcion' => 'C. Pediatria 02'],
            ['Descripcion' => 'C. Pediatria Neonatologia'],
            ['Descripcion' => 'C. Cirugia 1'],
            ['Descripcion' => 'C. Cirugia 2'],
            ['Descripcion' => 'C. Odontología Pediatrica 01'],
            ['Descripcion' => 'C. Odontología Pediatrica 02'],
            ['Descripcion' => 'C. Nutricion'],
            ['Descripcion' => 'C. Dermatología'],
            ['Descripcion' => 'C. Endocrinología'],
            ['Descripcion' => 'C. Topico Inyectable'],
        ];
        $ADMISION = [
            ['Descripcion' => 'Admision Normal'],
            ['Descripcion' => 'Admision COVID19'],
        ];
        foreach ($procedencias as $key => $value) {
            $procedencia = Procedencia::create($value);
            foreach (${$value['Descripcion']} as $key => $servicio) {
                $procedencia->servicios()->create($servicio);
            };
        }*/
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        /*
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('Servicios');
        Schema::enableForeignKeyConstraints();
        */
    }
}
