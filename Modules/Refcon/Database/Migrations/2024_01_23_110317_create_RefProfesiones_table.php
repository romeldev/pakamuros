<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefProfesionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefProfesiones', function (Blueprint $table) {
            $table->id('IdProfesion');
            $table->string('Descripcion');
            $table->string('IdColegio')->nullable();
        });

        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefProfesiones');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefProfesiones ON');
        DB::table('RefProfesiones')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefProfesiones OFF');
    }

    public function data()
    {
        return [
            [
                "IdProfesion" => "01",
                "Descripcion" => "MEDICO GENERAL"
            ],
            [
                "IdProfesion" => "02",
                "Descripcion" => "MEDICO NEUMOLOGO"
            ],
            [
                "IdProfesion" => "03",
                "Descripcion" => "MEDICO CARDIOLOGO"
            ],
            [
                "IdProfesion" => "04",
                "Descripcion" => "MEDICO NEUROLOGO"
            ],
            [
                "IdProfesion" => "05",
                "Descripcion" => "MEDICO GASTROENTEROLOGO"
            ],
            [
                "IdProfesion" => "06",
                "Descripcion" => "MEDICO DERMATOLOGO"
            ],
            [
                "IdProfesion" => "07",
                "Descripcion" => "MEDICO NEFROLOGO"
            ],
            [
                "IdProfesion" => "08",
                "Descripcion" => "MEDICO ONCOLOGO"
            ],
            [
                "IdProfesion" => "09",
                "Descripcion" => "MEDICO PSIQUIATRA"
            ],
            [
                "IdProfesion" => "10",
                "Descripcion" => "MEDICO CIRUJANO GENERAL"
            ],
            [
                "IdProfesion" => "11",
                "Descripcion" => "MEDICO TRAUMATOLOGO ORTOPEDISTA"
            ],
            [
                "IdProfesion" => "12",
                "Descripcion" => "MEDICO OTORRINOLARINGOLOGO"
            ],
            [
                "IdProfesion" => "13",
                "Descripcion" => "MEDICO OFTALMOLOGO"
            ],
            [
                "IdProfesion" => "14",
                "Descripcion" => "MEDICO UROLOGO"
            ],
            [
                "IdProfesion" => "15",
                "Descripcion" => "MEDICO CIRUJANO ONCOLOGO"
            ],
            [
                "IdProfesion" => "16",
                "Descripcion" => "MEDICO PATOLOGO"
            ],
            [
                "IdProfesion" => "17",
                "Descripcion" => "MEDICO OTROS CIRUGIA"
            ],
            [
                "IdProfesion" => "18",
                "Descripcion" => "MEDICO PEDIATRA"
            ],
            [
                "IdProfesion" => "19",
                "Descripcion" => "MEDICO GINECO-OBSTETRA"
            ],
            [
                "IdProfesion" => "20",
                "Descripcion" => "MEDICO EPIDEMIOLOGO"
            ],
            [
                "IdProfesion" => "21",
                "Descripcion" => "MEDICO RADIOLOGO"
            ],
            [
                "IdProfesion" => "22",
                "Descripcion" => "MEDICO OTRAS ESPECIALIDADES"
            ],
            [
                "IdProfesion" => "23",
                "Descripcion" => "OBSTETRIZ"
            ],
            [
                "IdProfesion" => "24",
                "Descripcion" => "NUTRICIONISTA"
            ],
            [
                "IdProfesion" => "25",
                "Descripcion" => "ODONTOLOGO"
            ],
            [
                "IdProfesion" => "26",
                "Descripcion" => "QUIMICO FARMACEUTICO"
            ],
            [
                "IdProfesion" => "27",
                "Descripcion" => "RADIOTERAPEUTA"
            ],
            [
                "IdProfesion" => "28",
                "Descripcion" => "PSICOLOGO"
            ],
            [
                "IdProfesion" => "29",
                "Descripcion" => "ENFERMERA (O)"
            ],
            [
                "IdProfesion" => "30",
                "Descripcion" => "TECNOLOGO MEDICO"
            ],
            [
                "IdProfesion" => "31",
                "Descripcion" => "BIOLOGO"
            ],
            [
                "IdProfesion" => "32",
                "Descripcion" => "VETERINARIO"
            ],
            [
                "IdProfesion" => "33",
                "Descripcion" => "ASISTENTA SOCIAL"
            ],
            [
                "IdProfesion" => "34",
                "Descripcion" => "TECNICOS DE SALUD"
            ],
            [
                "IdProfesion" => "35",
                "Descripcion" => "TECNICAS DE ENFERMERIA"
            ],
            [
                "IdProfesion" => "36",
                "Descripcion" => "TECNICO DE LABORATORIO"
            ],
            [
                "IdProfesion" => "37",
                "Descripcion" => "TECNICO RADIOLOGO"
            ],
            [
                "IdProfesion" => "38",
                "Descripcion" => "TECNICO DENTAL"
            ],
            [
                "IdProfesion" => "39",
                "Descripcion" => "TECNICO SANEAMIENTO AMBIENTAL"
            ],
            [
                "IdProfesion" => "40",
                "Descripcion" => "AUXILIARES DE SALUD"
            ],
            [
                "IdProfesion" => "41",
                "Descripcion" => "OTROS TECNICOS Y AUXILIARES"
            ],
            [
                "IdProfesion" => "42",
                "Descripcion" => "OTROS NO ESPECIFICADOS"
            ],
            [
                "IdProfesion" => "43",
                "Descripcion" => "INTERNO DE MEDICINA"
            ],
            [
                "IdProfesion" => "44",
                "Descripcion" => "INTERNOS NO MEDICOS"
            ],
            [
                "IdProfesion" => "45",
                "Descripcion" => "SERUMISTA MEDICO"
            ],
            [
                "IdProfesion" => "46",
                "Descripcion" => "SERUMISTA ENFERMERA"
            ],
            [
                "IdProfesion" => "47",
                "Descripcion" => "SERUMISTA ODONTOLOGO"
            ],
            [
                "IdProfesion" => "48",
                "Descripcion" => "SERUMISTA OBSTETRIZ"
            ],
            [
                "IdProfesion" => "49",
                "Descripcion" => "SERUMISTA SERVICIO SOCIAL"
            ],
            [
                "IdProfesion" => "50",
                "Descripcion" => "SERUMISTA PSICOLOGO"
            ],
            [
                "IdProfesion" => "51",
                "Descripcion" => "MEDICO RESIDENTE"
            ],
            [
                "IdProfesion" => "52",
                "Descripcion" => "AGENTE COMUNITARIO"
            ],
            [
                "IdProfesion" => "53",
                "Descripcion" => "ESTADISTICO"
            ],
            [
                "IdProfesion" => "54",
                "Descripcion" => "MEDICO CIRUJANO"
            ],
            [
                "IdProfesion" => "55",
                "Descripcion" => "CIRUJANO DENTISTA"
            ],
            [
                "IdProfesion" => "56",
                "Descripcion" => "LICENCIADO EN BIOLOGIA"
            ],
            [
                "IdProfesion" => "57",
                "Descripcion" => "LICENCIADO EN OBSTETRIZ"
            ],
            [
                "IdProfesion" => "58",
                "Descripcion" => "LICENCIADO EN ENFERMERÍA"
            ],
            [
                "IdProfesion" => "59",
                "Descripcion" => "LICENCIADO EN TRABAJO SOCIAL"
            ],
            [
                "IdProfesion" => "60",
                "Descripcion" => "LICENCIADO EN SERVICIO SOCIAL"
            ],
            [
                "IdProfesion" => "61",
                "Descripcion" => "LIC. EN PSICOLOGIA"
            ],
            [
                "IdProfesion" => "62",
                "Descripcion" => "LICENCIADO EN NUTRICION"
            ],
            [
                "IdProfesion" => "63",
                "Descripcion" => "LICENCIADO EN NUTRICION Y DIETETICA"
            ],
            [
                "IdProfesion" => "64",
                "Descripcion" => "MEDICO VETERINARIO"
            ],
            [
                "IdProfesion" => "65",
                "Descripcion" => "TECNICOS Y AUXILIARES"
            ],
            [
                "IdProfesion" => "66",
                "Descripcion" => "OTRAS PROFESIONES"
            ]
        ];
    }
}
