<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefEspecialidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefEspecialidades', function (Blueprint $table) {
            $table->string('Codigo', 10);
            $table->string('Descripcion');
            $table->primary('Codigo');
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
        Schema::dropIfExists('RefEspecialidades');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefEspecialidades ON');
        DB::table('RefEspecialidades')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefEspecialidades OFF');
    }

    public function data()
    {
        return [
                [
                    "Codigo" => "1-0001",
                    "Descripcion" => "ADMINISTRACIÓN DE HOSPITALES"
                ],
                [
                    "Codigo" => "3-0001",
                    "Descripcion" => "CIRUGÍA BUCAL MÁXILO FACIAL"
                ],
                [
                    "Codigo" => "8-0001",
                    "Descripcion" => "PSICOLOGÍA CLÍNICA Y DE LA SALUD"
                ],
                [
                    "Codigo" => "9-0001",
                    "Descripcion" => "TERAPIA FÍSICA Y REHABILITACIÓN"
                ],
                [
                    "Codigo" => "1-0002",
                    "Descripcion" => "ADMINISTRACIÓN DE SALUD 1"
                ],
                [
                    "Codigo" => "3-0002",
                    "Descripcion" => "CARIELOGÍA Y ENDODONCIA"
                ],
                [
                    "Codigo" => "8-0002",
                    "Descripcion" => "PSICOLOGÍA JURÍDICA"
                ],
                [
                    "Codigo" => "9-0002",
                    "Descripcion" => "LABORATORIO CLÍNICO Y ANATOMÍA PATOLÓGICA"
                ],
                [
                    "Codigo" => "1-0003",
                    "Descripcion" => "ADOLESCENTOLOGÍA ONCOLÓGICA"
                ],
                [
                    "Codigo" => "3-0003",
                    "Descripcion" => "MEDICINA Y PATOLOGÍA ESTOMATOLÓGICA"
                ],
                [
                    "Codigo" => "8-0003",
                    "Descripcion" => "PSICOLOGÍA ORGANIZACIONAL"
                ],
                [
                    "Codigo" => "9-0003",
                    "Descripcion" => "RADIOLOGÍA"
                ],
                [
                    "Codigo" => "1-0004",
                    "Descripcion" => "ANATOMÍA HUMANA"
                ],
                [
                    "Codigo" => "3-0004",
                    "Descripcion" => "ODONTOPEDRIATÍA"
                ],
                [
                    "Codigo" => "8-0004",
                    "Descripcion" => "PSICOLOGÍA EDUCACIONAL"
                ],
                [
                    "Codigo" => "9-0004",
                    "Descripcion" => "OPTOMETRÍA"
                ],
                [
                    "Codigo" => "1-0005",
                    "Descripcion" => "ANATOMÍA PATOLÓGICA"
                ],
                [
                    "Codigo" => "3-0005",
                    "Descripcion" => "ORTODONCIA Y ORTOPEDIA MAXILAR"
                ],
                [
                    "Codigo" => "8-0005",
                    "Descripcion" => "PSICOLOGÍA POLICIAL-MILITAR"
                ],
                [
                    "Codigo" => "9-0005",
                    "Descripcion" => "TERAPIA OCUPACIONAL"
                ],
                [
                    "Codigo" => "1-0006",
                    "Descripcion" => "ANATOMÍA PATOLÓGICA-PATOLOGÍA  CLÍNICA"
                ],
                [
                    "Codigo" => "3-0006",
                    "Descripcion" => "PERIODONCIA"
                ],
                [
                    "Codigo" => "8-0006",
                    "Descripcion" => "PSICOLOGÍA DEL DEPORTE"
                ],
                [
                    "Codigo" => "9-0006",
                    "Descripcion" => "TERAPIA DE LENGUAJE"
                ],
                [
                    "Codigo" => "3-0007",
                    "Descripcion" => "RADIOLOGÍA BUCAL Y MÁXILO FACIAL"
                ],
                [
                    "Codigo" => "8-0007",
                    "Descripcion" => "PSICOLOGÍA SOCIAL-COMUNITARIA"
                ],
                [
                    "Codigo" => "1-0008",
                    "Descripcion" => "ANESTESIOLOGÍA"
                ],
                [
                    "Codigo" => "3-0008",
                    "Descripcion" => "REHABILITACIÓN ORAL"
                ],
                [
                    "Codigo" => "8-0008",
                    "Descripcion" => "PSICOLOGÍA DEL ADULTO MAYOR"
                ],
                [
                    "Codigo" => "1-0009",
                    "Descripcion" => "ANGIOLOGÍA"
                ],
                [
                    "Codigo" => "3-0009",
                    "Descripcion" => "SALUD PÚBLICA ESTOMATOLÓGICA"
                ],
                [
                    "Codigo" => "8-0009",
                    "Descripcion" => "PSICOLOGÍA DE LAS EMERGENCIAS Y DESASTRES"
                ],
                [
                    "Codigo" => "1-0010",
                    "Descripcion" => "BIOQUÍMICA 2"
                ],
                [
                    "Codigo" => "3-0010",
                    "Descripcion" => "ODONTOLOGÍA FORENSE"
                ],
                [
                    "Codigo" => "8-0010",
                    "Descripcion" => "PSICOLOGÍA DE LA FAMILIA"
                ],
                [
                    "Codigo" => "1-0011",
                    "Descripcion" => "CARDIOLOGÍA"
                ],
                [
                    "Codigo" => "3-0011",
                    "Descripcion" => "ESTOMATOLÓGICA DE PACIENTES ESPECIALES"
                ],
                [
                    "Codigo" => "8-0011",
                    "Descripcion" => "PSICOLOGÍA DE LAS ADICCIONES"
                ],
                [
                    "Codigo" => "1-0012",
                    "Descripcion" => "CIRUGÍA CARDIOVASCULAR PEDIÁTRICA"
                ],
                [
                    "Codigo" => "8-0012",
                    "Descripcion" => "PSICOLOGÍA AMBIENTAL"
                ],
                [
                    "Codigo" => "1-0013",
                    "Descripcion" => "CIRUGÍA DE CABEZA Y CUELLO"
                ],
                [
                    "Codigo" => "8-0013",
                    "Descripcion" => "PSICOLOGÍA POLÍTICA"
                ],
                [
                    "Codigo" => "1-0014",
                    "Descripcion" => "CIRUGÍA DE MANO"
                ],
                [
                    "Codigo" => "8-0014",
                    "Descripcion" => "PSICOLOGÍA PENITENCIARIA"
                ],
                [
                    "Codigo" => "1-0015",
                    "Descripcion" => "CIRUGÍA GENERAL"
                ],
                [
                    "Codigo" => "1-0016",
                    "Descripcion" => "CIRUGÍA GENERAL Y ONCOLÓGICA"
                ],
                [
                    "Codigo" => "1-0017",
                    "Descripcion" => "CIRUGÍA NEUMOLÓGICA"
                ],
                [
                    "Codigo" => "1-0018",
                    "Descripcion" => "CIRUGÍA PEDIÁTRICA"
                ],
                [
                    "Codigo" => "1-0019",
                    "Descripcion" => "CIRUGÍA PLÁSTICA Y REPARADORA"
                ],
                [
                    "Codigo" => "1-0020",
                    "Descripcion" => "CIRUGÍA DE TÓRAX Y CARDIOVASCULAR"
                ],
                [
                    "Codigo" => "1-0021",
                    "Descripcion" => "DERMATOLOGÍA"
                ],
                [
                    "Codigo" => "1-0022",
                    "Descripcion" => "EMBRIONOLOGÍA"
                ],
                [
                    "Codigo" => "1-0023",
                    "Descripcion" => "ENDOCRINOLOGÍA"
                ],
                [
                    "Codigo" => "1-0024",
                    "Descripcion" => "ENDOCRINOLOGÍA PEDIÁTRICA Y  GENÉTICA"
                ],
                [
                    "Codigo" => "1-0025",
                    "Descripcion" => "ENFERMEDADES INFECCIOSAS Y  TROPICALES"
                ],
                [
                    "Codigo" => "1-0026",
                    "Descripcion" => "EPIDEMIOLOGÍA"
                ],
                [
                    "Codigo" => "1-0027",
                    "Descripcion" => "FARMACOLOGÍA"
                ],
                [
                    "Codigo" => "1-0028",
                    "Descripcion" => "FISIOLOGÍA"
                ],
                [
                    "Codigo" => "1-0029",
                    "Descripcion" => "GASTROENTEROLOGÍA"
                ],
                [
                    "Codigo" => "1-0030",
                    "Descripcion" => "GASTROENTEROLOGÍA PEDIÁTRICA"
                ],
                [
                    "Codigo" => "1-0031",
                    "Descripcion" => "GENÉTICA"
                ],
                [
                    "Codigo" => "1-0032",
                    "Descripcion" => "GERIATRÍA"
                ],
                [
                    "Codigo" => "1-0033",
                    "Descripcion" => "GINECOLOGÍA ONCOLÓGICA"
                ],
                [
                    "Codigo" => "1-0034",
                    "Descripcion" => "GINECOLOGÍA Y OBSTETRICIA"
                ],
                [
                    "Codigo" => "1-0035",
                    "Descripcion" => "HEMATOLOGÍA"
                ],
                [
                    "Codigo" => "1-0036",
                    "Descripcion" => "HISTOLOGÍA"
                ],
                [
                    "Codigo" => "1-0037",
                    "Descripcion" => "HISTOPATOLOGÍA"
                ],
                [
                    "Codigo" => "1-0038",
                    "Descripcion" => "INFECTOLOGÍA PEDIÁTRICA"
                ],
                [
                    "Codigo" => "1-0039",
                    "Descripcion" => "INMUNOLOGÍA Y ALERGIA"
                ],
                [
                    "Codigo" => "1-0040",
                    "Descripcion" => "INMUNOLOGÍA Y REUMATOLOGÍA"
                ],
                [
                    "Codigo" => "1-0041",
                    "Descripcion" => "LABORATORIO CLÍNICO"
                ],
                [
                    "Codigo" => "1-0042",
                    "Descripcion" => "LABORATORIO CLÍNICO Y ANATOMÍA  PATOLÓGICA"
                ],
                [
                    "Codigo" => "1-0043",
                    "Descripcion" => "MEDICINA DE EMERGENCIA Y DESASTRES"
                ],
                [
                    "Codigo" => "1-0044",
                    "Descripcion" => "MEDICINA DEL DEPORTE "
                ],
                [
                    "Codigo" => "1-0045",
                    "Descripcion" => "MEDICINA DEL TRABAJO "
                ],
                [
                    "Codigo" => "1-0046",
                    "Descripcion" => "MEDICINA FAMILIAR "
                ],
                [
                    "Codigo" => "1-0047",
                    "Descripcion" => "MEDICINA FÍSICA Y REHABILITACIÓN"
                ],
                [
                    "Codigo" => "1-0048",
                    "Descripcion" => "MEDICINA GENERAL INTEGRAL "
                ],
                [
                    "Codigo" => "1-0049",
                    "Descripcion" => "MEDICINA GENERAL Y ONCOLÓGICA "
                ],
                [
                    "Codigo" => "1-0050",
                    "Descripcion" => "MEDICINA INTEGRAL Y GESTIÓN EN SALUD"
                ],
                [
                    "Codigo" => "1-0051",
                    "Descripcion" => "MEDICINA INTENSIVA "
                ],
                [
                    "Codigo" => "1-0052",
                    "Descripcion" => "MEDICINA INTENSIVA PEDIÁTRICA"
                ],
                [
                    "Codigo" => "1-0053",
                    "Descripcion" => "MEDICINA INTERNA "
                ],
                [
                    "Codigo" => "1-0054",
                    "Descripcion" => "MEDICINA LEGAL "
                ],
                [
                    "Codigo" => "1-0055",
                    "Descripcion" => "MEDICINA OCUPACIONAL Y MEDIO  AMBIENTE"
                ],
                [
                    "Codigo" => "1-0056",
                    "Descripcion" => "MEDICNA NUCLEAR "
                ],
                [
                    "Codigo" => "1-0057",
                    "Descripcion" => "NEFROLOGÍA"
                ],
                [
                    "Codigo" => "1-0058",
                    "Descripcion" => "NEFROLOGÍA PEDIÁTRICA"
                ],
                [
                    "Codigo" => "1-0059",
                    "Descripcion" => "NEONATOLOGÍA"
                ],
                [
                    "Codigo" => "1-0060",
                    "Descripcion" => "NEUMOLOGÍA"
                ],
                [
                    "Codigo" => "1-0061",
                    "Descripcion" => "NEUMOLOGÍA PEDIÁTRICA "
                ],
                [
                    "Codigo" => "1-0062",
                    "Descripcion" => "NEUROCIRUGÍA"
                ],
                [
                    "Codigo" => "1-0063",
                    "Descripcion" => "NEUROLOGÍA"
                ],
                [
                    "Codigo" => "1-0064",
                    "Descripcion" => "NEUROLOGÍA PEDIÁTRICA"
                ],
                [
                    "Codigo" => "1-0065",
                    "Descripcion" => "NUTRICIÓN"
                ],
                [
                    "Codigo" => "1-0066",
                    "Descripcion" => "OFTALMOLOGÍA"
                ],
                [
                    "Codigo" => "1-0067",
                    "Descripcion" => "OFTALMOLOGÍA ONCOLÓGICA"
                ],
                [
                    "Codigo" => "1-0068",
                    "Descripcion" => "ONCOLOGÍA MÉDICA "
                ],
                [
                    "Codigo" => "1-0069",
                    "Descripcion" => "ONCOLOGÍA QUIRÚRGICA "
                ],
                [
                    "Codigo" => "1-0070",
                    "Descripcion" => "ORTOPEDIA Y TRAUMATOLOGÍA "
                ],
                [
                    "Codigo" => "1-0071",
                    "Descripcion" => "OTORRINOLARINGOLOGÍA"
                ],
                [
                    "Codigo" => "1-0072",
                    "Descripcion" => "PARASITOLOGÍA"
                ],
                [
                    "Codigo" => "1-0073",
                    "Descripcion" => "PATOLOGÍA CLÍNICA "
                ],
                [
                    "Codigo" => "1-0074",
                    "Descripcion" => "PATOLOGÍA ONCOLÓGICA"
                ],
                [
                    "Codigo" => "1-0075",
                    "Descripcion" => "PATOLOGÍA Y LABORATORIO CLÍNICO"
                ],
                [
                    "Codigo" => "1-0076",
                    "Descripcion" => "PEDIATRÍA"
                ],
                [
                    "Codigo" => "1-0077",
                    "Descripcion" => "PROCTOLOGÍA"
                ],
                [
                    "Codigo" => "1-0078",
                    "Descripcion" => "PSIQUIATRÍA"
                ],
                [
                    "Codigo" => "1-0079",
                    "Descripcion" => "PSIQUIATRÍA INFANTIL"
                ],
                [
                    "Codigo" => "1-0080",
                    "Descripcion" => "RADIODIAGNÓSTICO"
                ],
                [
                    "Codigo" => "1-0081",
                    "Descripcion" => "RADIOLOGÍA"
                ],
                [
                    "Codigo" => "1-0082",
                    "Descripcion" => "RADIOTERAPIA"
                ],
                [
                    "Codigo" => "1-0083",
                    "Descripcion" => "REUMATOLOGÍA"
                ],
                [
                    "Codigo" => "1-0084",
                    "Descripcion" => "SALUD PÚBLICA "
                ],
                [
                    "Codigo" => "1-0085",
                    "Descripcion" => "UROLOGÍA"
                ],
                [
                    "Codigo" => "1-0086",
                    "Descripcion" => "UROLOGÍA GENERAL Y ONCOLÓGICA"
                ],
                [
                    "Codigo" => "1-0087",
                    "Descripcion" => "VENEREOLOGÍA"
                ],
                [
                    "Codigo" => "1-0089",
                    "Descripcion" => "SISTEMAS HOSPITALARIOS"
                ],
                [
                    "Codigo" => "1-0091",
                    "Descripcion" => "ODONTOLOGIA"
                ],
                [
                    "Codigo" => "99-092",
                    "Descripcion" => "NO APLICA"
                ],
                [
                    "Codigo" => "99-093",
                    "Descripcion" => "ACTUALIZAR"
                ]
        ];
    }
}
