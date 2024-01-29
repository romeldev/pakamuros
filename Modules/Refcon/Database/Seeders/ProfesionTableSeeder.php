<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\TipoSexo;

class TipoSexoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.TipoSexo::tableName().' ON');

        foreach ($this->data() as $row) {
            TipoSexo::updateOrCreate(
                ['IdTipoSexo' => $row['IdTipoSexo']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.TipoSexo::tableName().' OFF');
    }

    public function data()
    {
        return [
            "data" => [
                [
                    "codigo_profesion" => "01",
                    "profesion" => "MEDICO GENERAL"
                ],
                [
                    "codigo_profesion" => "02",
                    "profesion" => "MEDICO NEUMOLOGO"
                ],
                [
                    "codigo_profesion" => "03",
                    "profesion" => "MEDICO CARDIOLOGO"
                ],
                [
                    "codigo_profesion" => "04",
                    "profesion" => "MEDICO NEUROLOGO"
                ],
                [
                    "codigo_profesion" => "05",
                    "profesion" => "MEDICO GASTROENTEROLOGO"
                ],
                [
                    "codigo_profesion" => "06",
                    "profesion" => "MEDICO DERMATOLOGO"
                ],
                [
                    "codigo_profesion" => "07",
                    "profesion" => "MEDICO NEFROLOGO"
                ],
                [
                    "codigo_profesion" => "08",
                    "profesion" => "MEDICO ONCOLOGO"
                ],
                [
                    "codigo_profesion" => "09",
                    "profesion" => "MEDICO PSIQUIATRA"
                ],
                [
                    "codigo_profesion" => "10",
                    "profesion" => "MEDICO CIRUJANO GENERAL"
                ],
                [
                    "codigo_profesion" => "11",
                    "profesion" => "MEDICO TRAUMATOLOGO ORTOPEDISTA"
                ],
                [
                    "codigo_profesion" => "12",
                    "profesion" => "MEDICO OTORRINOLARINGOLOGO"
                ],
                [
                    "codigo_profesion" => "13",
                    "profesion" => "MEDICO OFTALMOLOGO"
                ],
                [
                    "codigo_profesion" => "14",
                    "profesion" => "MEDICO UROLOGO"
                ],
                [
                    "codigo_profesion" => "15",
                    "profesion" => "MEDICO CIRUJANO ONCOLOGO"
                ],
                [
                    "codigo_profesion" => "16",
                    "profesion" => "MEDICO PATOLOGO"
                ],
                [
                    "codigo_profesion" => "17",
                    "profesion" => "MEDICO OTROS CIRUGIA"
                ],
                [
                    "codigo_profesion" => "18",
                    "profesion" => "MEDICO PEDIATRA"
                ],
                [
                    "codigo_profesion" => "19",
                    "profesion" => "MEDICO GINECO-OBSTETRA"
                ],
                [
                    "codigo_profesion" => "20",
                    "profesion" => "MEDICO EPIDEMIOLOGO"
                ],
                [
                    "codigo_profesion" => "21",
                    "profesion" => "MEDICO RADIOLOGO"
                ],
                [
                    "codigo_profesion" => "22",
                    "profesion" => "MEDICO OTRAS ESPECIALIDADES"
                ],
                [
                    "codigo_profesion" => "23",
                    "profesion" => "OBSTETRIZ"
                ],
                [
                    "codigo_profesion" => "24",
                    "profesion" => "NUTRICIONISTA"
                ],
                [
                    "codigo_profesion" => "25",
                    "profesion" => "ODONTOLOGO"
                ],
                [
                    "codigo_profesion" => "26",
                    "profesion" => "QUIMICO FARMACEUTICO"
                ],
                [
                    "codigo_profesion" => "27",
                    "profesion" => "RADIOTERAPEUTA"
                ],
                [
                    "codigo_profesion" => "28",
                    "profesion" => "PSICOLOGO"
                ],
                [
                    "codigo_profesion" => "29",
                    "profesion" => "ENFERMERA (O)"
                ],
                [
                    "codigo_profesion" => "30",
                    "profesion" => "TECNOLOGO MEDICO"
                ],
                [
                    "codigo_profesion" => "31",
                    "profesion" => "BIOLOGO"
                ],
                [
                    "codigo_profesion" => "32",
                    "profesion" => "VETERINARIO"
                ],
                [
                    "codigo_profesion" => "33",
                    "profesion" => "ASISTENTA SOCIAL"
                ],
                [
                    "codigo_profesion" => "34",
                    "profesion" => "TECNICOS DE SALUD"
                ],
                [
                    "codigo_profesion" => "35",
                    "profesion" => "TECNICAS DE ENFERMERIA"
                ],
                [
                    "codigo_profesion" => "36",
                    "profesion" => "TECNICO DE LABORATORIO"
                ],
                [
                    "codigo_profesion" => "37",
                    "profesion" => "TECNICO RADIOLOGO"
                ],
                [
                    "codigo_profesion" => "38",
                    "profesion" => "TECNICO DENTAL"
                ],
                [
                    "codigo_profesion" => "39",
                    "profesion" => "TECNICO SANEAMIENTO AMBIENTAL"
                ],
                [
                    "codigo_profesion" => "40",
                    "profesion" => "AUXILIARES DE SALUD"
                ],
                [
                    "codigo_profesion" => "41",
                    "profesion" => "OTROS TECNICOS Y AUXILIARES"
                ],
                [
                    "codigo_profesion" => "42",
                    "profesion" => "OTROS NO ESPECIFICADOS"
                ],
                [
                    "codigo_profesion" => "43",
                    "profesion" => "INTERNO DE MEDICINA"
                ],
                [
                    "codigo_profesion" => "44",
                    "profesion" => "INTERNOS NO MEDICOS"
                ],
                [
                    "codigo_profesion" => "45",
                    "profesion" => "SERUMISTA MEDICO"
                ],
                [
                    "codigo_profesion" => "46",
                    "profesion" => "SERUMISTA ENFERMERA"
                ],
                [
                    "codigo_profesion" => "47",
                    "profesion" => "SERUMISTA ODONTOLOGO"
                ],
                [
                    "codigo_profesion" => "48",
                    "profesion" => "SERUMISTA OBSTETRIZ"
                ],
                [
                    "codigo_profesion" => "49",
                    "profesion" => "SERUMISTA SERVICIO SOCIAL"
                ],
                [
                    "codigo_profesion" => "50",
                    "profesion" => "SERUMISTA PSICOLOGO"
                ],
                [
                    "codigo_profesion" => "51",
                    "profesion" => "MEDICO RESIDENTE"
                ],
                [
                    "codigo_profesion" => "52",
                    "profesion" => "AGENTE COMUNITARIO"
                ],
                [
                    "codigo_profesion" => "53",
                    "profesion" => "ESTADISTICO"
                ],
                [
                    "codigo_profesion" => "54",
                    "profesion" => "MEDICO CIRUJANO"
                ],
                [
                    "codigo_profesion" => "55",
                    "profesion" => "CIRUJANO DENTISTA"
                ],
                [
                    "codigo_profesion" => "56",
                    "profesion" => "LICENCIADO EN BIOLOGIA"
                ],
                [
                    "codigo_profesion" => "57",
                    "profesion" => "LICENCIADO EN OBSTETRIZ"
                ],
                [
                    "codigo_profesion" => "58",
                    "profesion" => "LICENCIADO EN ENFERMERÍA"
                ],
                [
                    "codigo_profesion" => "59",
                    "profesion" => "LICENCIADO EN TRABAJO SOCIAL"
                ],
                [
                    "codigo_profesion" => "60",
                    "profesion" => "LICENCIADO EN SERVICIO SOCIAL"
                ],
                [
                    "codigo_profesion" => "61",
                    "profesion" => "LIC. EN PSICOLOGIA"
                ],
                [
                    "codigo_profesion" => "62",
                    "profesion" => "LICENCIADO EN NUTRICION"
                ],
                [
                    "codigo_profesion" => "63",
                    "profesion" => "LICENCIADO EN NUTRICION Y DIETETICA"
                ],
                [
                    "codigo_profesion" => "64",
                    "profesion" => "MEDICO VETERINARIO"
                ],
                [
                    "codigo_profesion" => "65",
                    "profesion" => "TECNICOS Y AUXILIARES"
                ],
                [
                    "codigo_profesion" => "66",
                    "profesion" => "OTRAS PROFESIONES"
                ]
            ]
        ];
    }
}
