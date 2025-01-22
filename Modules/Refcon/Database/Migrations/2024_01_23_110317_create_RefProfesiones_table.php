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
            $table->string('Codigo', 2);
            $table->string('Descripcion');
            $table->string('CodigoColegio', 2)->nullable();

            $table->primary('Codigo');
            $table->foreign('CodigoColegio')->references('Codigo')->on('RefColegios');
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
        // DB::unprepared('SET IDENTITY_INSERT RefProfesiones ON');
        DB::table('RefProfesiones')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefProfesiones OFF');
    }

    public function data()
    {
        return [
            [
                "Codigo" => "01",
                "Descripcion" => "MEDICO GENERAL",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "02",
                "Descripcion" => "MEDICO NEUMOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "03",
                "Descripcion" => "MEDICO CARDIOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "04",
                "Descripcion" => "MEDICO NEUROLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "05",
                "Descripcion" => "MEDICO GASTROENTEROLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "06",
                "Descripcion" => "MEDICO DERMATOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "07",
                "Descripcion" => "MEDICO NEFROLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "08",
                "Descripcion" => "MEDICO ONCOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "09",
                "Descripcion" => "MEDICO PSIQUIATRA",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "10",
                "Descripcion" => "MEDICO CIRUJANO GENERAL",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "11",
                "Descripcion" => "MEDICO TRAUMATOLOGO ORTOPEDISTA",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "12",
                "Descripcion" => "MEDICO OTORRINOLARINGOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "13",
                "Descripcion" => "MEDICO OFTALMOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "14",
                "Descripcion" => "MEDICO UROLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "15",
                "Descripcion" => "MEDICO CIRUJANO ONCOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "16",
                "Descripcion" => "MEDICO PATOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "17",
                "Descripcion" => "MEDICO OTROS CIRUGIA",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "18",
                "Descripcion" => "MEDICO PEDIATRA",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "19",
                "Descripcion" => "MEDICO GINECO-OBSTETRA",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "20",
                "Descripcion" => "MEDICO EPIDEMIOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "21",
                "Descripcion" => "MEDICO RADIOLOGO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "22",
                "Descripcion" => "MEDICO OTRAS ESPECIALIDADES",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "23",
                "Descripcion" => "OBSTETRIZ",
                "CodigoColegio" => "05",
            ],
            [
                "Codigo" => "24",
                "Descripcion" => "NUTRICIONISTA",
                "CodigoColegio" => "10",
            ],
            [
                "Codigo" => "25",
                "Descripcion" => "ODONTOLOGO",
                "CodigoColegio" => "03",
            ],
            [
                "Codigo" => "26",
                "Descripcion" => "QUIMICO FARMACEUTICO",
                "CodigoColegio" => "02",
            ],
            [
                "Codigo" => "27",
                "Descripcion" => "RADIOTERAPEUTA",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "28",
                "Descripcion" => "PSICOLOGO",
                "CodigoColegio" => "08",
            ],
            [
                "Codigo" => "29",
                "Descripcion" => "ENFERMERA (O)",
                "CodigoColegio" => "06",
            ],
            [
                "Codigo" => "30",
                "Descripcion" => "TECNOLOGO MEDICO",
                "CodigoColegio" => "09",
            ],
            [
                "Codigo" => "31",
                "Descripcion" => "BIOLOGO",
                "CodigoColegio" => "04",
            ],
            [
                "Codigo" => "32",
                "Descripcion" => "VETERINARIO",
                "CodigoColegio" => "11",
            ],
            [
                "Codigo" => "33",
                "Descripcion" => "ASISTENTA SOCIAL",
                "CodigoColegio" => "07",
            ],
            [
                "Codigo" => "34",
                "Descripcion" => "TECNICOS DE SALUD",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "35",
                "Descripcion" => "TECNICAS DE ENFERMERIA",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "36",
                "Descripcion" => "TECNICO DE LABORATORIO",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "37",
                "Descripcion" => "TECNICO RADIOLOGO",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "38",
                "Descripcion" => "TECNICO DENTAL",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "39",
                "Descripcion" => "TECNICO SANEAMIENTO AMBIENTAL",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "40",
                "Descripcion" => "AUXILIARES DE SALUD",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "41",
                "Descripcion" => "OTROS TECNICOS Y AUXILIARES",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "42",
                "Descripcion" => "OTROS NO ESPECIFICADOS",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "43",
                "Descripcion" => "INTERNO DE MEDICINA",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "44",
                "Descripcion" => "INTERNOS NO MEDICOS",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "45",
                "Descripcion" => "SERUMISTA MEDICO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "46",
                "Descripcion" => "SERUMISTA ENFERMERA",
                "CodigoColegio" => "06",
            ],
            [
                "Codigo" => "47",
                "Descripcion" => "SERUMISTA ODONTOLOGO",
                "CodigoColegio" => "03",
            ],
            [
                "Codigo" => "48",
                "Descripcion" => "SERUMISTA OBSTETRIZ",
                "CodigoColegio" => "05",
            ],
            [
                "Codigo" => "49",
                "Descripcion" => "SERUMISTA SERVICIO SOCIAL",
                "CodigoColegio" => "07",
            ],
            [
                "Codigo" => "50",
                "Descripcion" => "SERUMISTA PSICOLOGO",
                "CodigoColegio" => "08",
            ],
            [
                "Codigo" => "51",
                "Descripcion" => "MEDICO RESIDENTE",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "52",
                "Descripcion" => "AGENTE COMUNITARIO",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "53",
                "Descripcion" => "ESTADISTICO",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "54",
                "Descripcion" => "MEDICO CIRUJANO",
                "CodigoColegio" => "01",
            ],
            [
                "Codigo" => "55",
                "Descripcion" => "CIRUJANO DENTISTA",
                "CodigoColegio" => "03",
            ],
            [
                "Codigo" => "56",
                "Descripcion" => "LICENCIADO EN BIOLOGIA",
                "CodigoColegio" => "04",
            ],
            [
                "Codigo" => "57",
                "Descripcion" => "LICENCIADO EN OBSTETRIZ",
                "CodigoColegio" => "05",
            ],
            [
                "Codigo" => "58",
                "Descripcion" => "LICENCIADO EN ENFERMERÍA",
                "CodigoColegio" => "06",
            ],
            [
                "Codigo" => "59",
                "Descripcion" => "LICENCIADO EN TRABAJO SOCIAL",
                "CodigoColegio" => "07",
            ],
            [
                "Codigo" => "60",
                "Descripcion" => "LICENCIADO EN SERVICIO SOCIAL",
                "CodigoColegio" => "07",
            ],
            [
                "Codigo" => "61",
                "Descripcion" => "LIC. EN PSICOLOGIA",
                "CodigoColegio" => "08",
            ],
            [
                "Codigo" => "62",
                "Descripcion" => "LICENCIADO EN NUTRICION",
                "CodigoColegio" => "10",
            ],
            [
                "Codigo" => "63",
                "Descripcion" => "LICENCIADO EN NUTRICION Y DIETETICA",
                "CodigoColegio" => "10",
            ],
            [
                "Codigo" => "64",
                "Descripcion" => "MEDICO VETERINARIO",
                "CodigoColegio" => "11",
            ],
            [
                "Codigo" => "65",
                "Descripcion" => "TECNICOS Y AUXILIARES",
                "CodigoColegio" => null,
            ],
            [
                "Codigo" => "66",
                "Descripcion" => "OTRAS PROFESIONES",
                "CodigoColegio" => null,
            ]
        ];
    }
}
