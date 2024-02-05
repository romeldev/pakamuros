<?php

namespace Modules\SISPRO\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SISPRO\Models\Maestra\Preventivo;

class PreventivoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        foreach($this->data() as $row)
        {
            Preventivo::updateOrCreate([
                "Codigo" => $row["Codigo"]
            ], $row);
        }
    }

    public function data()
    {
        return [
            [
                "Codigo" => "001",
                "Descripcion" => "Peso Recién Nacido (gr.)"
            ],
            [
                "Codigo" => "002",
                "Descripcion" => "Lactancia Materna Exclusiva"
            ],
            [
                "Codigo" => "003",
                "Descripcion" => "Peso (Kg)"
            ],
            [
                "Codigo" => "004",
                "Descripcion" => "Talla (cm.)"
            ],
            [
                "Codigo" => "005",
                "Descripcion" => "Edad Gestacional (en Semanas)"
            ],
            [
                "Codigo" => "006",
                "Descripcion" => "Hemoglobina"
            ],
            [
                "Codigo" => "007",
                "Descripcion" => "DT Adultos"
            ],
            [
                "Codigo" => "008",
                "Descripcion" => "Peso Materno Perinatal"
            ],
            [
                "Codigo" => "009",
                "Descripcion" => "Talla Materno Perinatal"
            ],
            [
                "Codigo" => "010",
                "Descripcion" => "Altura Uterina"
            ],
            [
                "Codigo" => "011",
                "Descripcion" => "Tamizaje"
            ],
            [
                "Codigo" => "012",
                "Descripcion" => "Refuerzo"
            ],
            [
                "Codigo" => "013",
                "Descripcion" => "Consejeria Integral"
            ],
            [
                "Codigo" => "014",
                "Descripcion" => "IMC (Kg/m2)"
            ],
            [
                "Codigo" => "015",
                "Descripcion" => "PAB (cm.)"
            ],
            [
                "Codigo" => "018",
                "Descripcion" => "Valoración Clinica del Adulto Mayor (VACAM) anual"
            ],
            [
                "Codigo" => "019",
                "Descripcion" => "Prematuro al Nacer"
            ],
            [
                "Codigo" => "020",
                "Descripcion" => "Bajo peso al Nacer"
            ],
            [
                "Codigo" => "021",
                "Descripcion" => "Enfermedad Congénita/Secuelas de nacimiento"
            ],
            [
                "Codigo" => "102",
                "Descripcion" => "Vacuna BCG"
            ],
            [
                "Codigo" => "106",
                "Descripcion" => "Vacuna Antisarampionosa"
            ],
            [
                "Codigo" => "111",
                "Descripcion" => "Edad nino Control"
            ],
            [
                "Codigo" => "117",
                "Descripcion" => "Vacuna DPT"
            ],
            [
                "Codigo" => "118",
                "Descripcion" => "Vacuna Antipolio"
            ],
            [
                "Codigo" => "119",
                "Descripcion" => "Vacuna Anti Hepatitis B"
            ],
            [
                "Codigo" => "120",
                "Descripcion" => "Control CRED"
            ],
            [
                "Codigo" => "121",
                "Descripcion" => "Vacuna Anti Parotiditis"
            ],
            [
                "Codigo" => "122",
                "Descripcion" => "Vacuna Anti Rubeola"
            ],
            [
                "Codigo" => "123",
                "Descripcion" => "Vacuna Anti Haemophilus Influenzae"
            ],
            [
                "Codigo" => "124",
                "Descripcion" => "Vacuna Pentavalente"
            ],
            [
                "Codigo" => "125",
                "Descripcion" => "Vacuna contra Sarampión, Paperas y Rubéola (SPR)"
            ],
            [
                "Codigo" => "126",
                "Descripcion" => "Vacuna contra Neumococo"
            ],
            [
                "Codigo" => "127",
                "Descripcion" => "Vacuna contra Rotavirus"
            ],
            [
                "Codigo" => "207",
                "Descripcion" => "Control Pre-Natal"
            ],
            [
                "Codigo" => "208",
                "Descripcion" => "Vacuna Antitetánica"
            ],
            [
                "Codigo" => "209",
                "Descripcion" => "Control de Puerperio"
            ],
            [
                "Codigo" => "211",
                "Descripcion" => "Vacuna Anti Amarílica (AMA)"
            ],
            [
                "Codigo" => "300",
                "Descripcion" => "CPN"
            ],
            [
                "Codigo" => "301",
                "Descripcion" => "P.A. (mmHg)"
            ],
            [
                "Codigo" => "302",
                "Descripcion" => "Psicoprofilaxis"
            ],
            [
                "Codigo" => "303",
                "Descripcion" => "Administración Oxitocina (puerp. inmed)"
            ],
            [
                "Codigo" => "304",
                "Descripcion" => "Edad Gestacional RN (SEM)"
            ],
            [
                "Codigo" => "305",
                "Descripcion" => "APGAR 1°"
            ],
            [
                "Codigo" => "306",
                "Descripcion" => "APGAR 5°"
            ],
            [
                "Codigo" => "307",
                "Descripcion" => "Consejeria Nutricional"
            ],
            [
                "Codigo" => "308",
                "Descripcion" => "Consejeria PPFF"
            ],
            [
                "Codigo" => "309",
                "Descripcion" => "Profilaxis Ocular"
            ],
            [
                "Codigo" => "310",
                "Descripcion" => "Administración Suplementaria Nutricional"
            ],
            [
                "Codigo" => "311",
                "Descripcion" => "Administración Vitamina K"
            ],
            [
                "Codigo" => "312",
                "Descripcion" => "EEDP / TEPSI"
            ],
            [
                "Codigo" => "313",
                "Descripcion" => "Vacuna Antipolio Oral APO"
            ],
            [
                "Codigo" => "314",
                "Descripcion" => "Vacuna ASA"
            ],
            [
                "Codigo" => "315",
                "Descripcion" => "Vacuna contra la Hepatitis B en recien nacidos (HVB)"
            ],
            [
                "Codigo" => "316",
                "Descripcion" => "Vacuna Antipolio Inactivada inyectable (IPV)"
            ],
            [
                "Codigo" => "317",
                "Descripcion" => "Vacuna Sarampión y Rubeola (SR)"
            ],
            [
                "Codigo" => "318",
                "Descripcion" => "Virus Influenza Estacional"
            ],
            [
                "Codigo" => "319",
                "Descripcion" => "Vacuna contra el Virus de Papiloma Humano (VPH)"
            ],
            [
                "Codigo" => "323",
                "Descripcion" => "Vacuna Haemophilus Influenzae tipo B (HIB)"
            ],
            [
                "Codigo" => "324",
                "Descripcion" => "Vacuna Toxoide Diftotetano Pediatrico - DT"
            ],
            [
                "Codigo" => "325",
                "Descripcion" => "Vacuna DT Adultos"
            ],
            [
                "Codigo" => "400",
                "Descripcion" => "EEDP / TEPSI/TA**"
            ],
            [
                "Codigo" => "401",
                "Descripcion" => "Eval. Integral de Salud del joven o adulto anual"
            ],
            [
                "Codigo" => "403",
                "Descripcion" => "Vacuna contra la Hepatitis B (HVB) mayores de 5 años"
            ],
            [
                "Codigo" => "404",
                "Descripcion" => "Número de acompañantes de la Gestante o puerpera en casa materna"
            ],
            [
                "Codigo" => "405",
                "Descripcion" => "Vacuna contra Influenza"
            ],
            [
                "Codigo" => "407",
                "Descripcion" => "Tamizaje de Salud Mental"
            ],
            [
                "Codigo" => "408",
                "Descripcion" => "Parto Vertical"
            ],
            [
                "Codigo" => "409",
                "Descripcion" => "Corte Tardío de Cordón (2 a 3 min)"
            ],
            [
                "Codigo" => "410",
                "Descripcion" => "Vacunas completas para la edad"
            ],
            [
                "Codigo" => "411",
                "Descripcion" => "Vacuna contra la varicela"
            ],
            [
                "Codigo" => "412",
                "Descripcion" => "Vacuna dPta para gestante"
            ],
            [
                "Codigo" => "413",
                "Descripcion" => "Vacuna Contra Hepatitis A (HAV)"
            ]
        ];
    }
}
