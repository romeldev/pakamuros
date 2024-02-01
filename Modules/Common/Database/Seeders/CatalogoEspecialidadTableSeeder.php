<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\CatalogoEspecialidad;

class CatalogoEspecialidadTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.CatalogoEspecialidad::tableName().' ON');
        
        foreach($this->data() as $row) {
            CatalogoEspecialidad::updateOrCreate([
                'IdEspecialidad' => $row['IdEspecialidad']
            ], $row);
        }

        DB::unprepared('SET IDENTITY_INSERT '.CatalogoEspecialidad::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdEspecialidad' => 1, 'IdEspecialidadSis' => '24', 'Descripcion' => 'ADMINISTRACIÓN Y GESTIÓN EN SALUD/ADMINISTRACIÓN DE SALUD' ],
            [ 'IdEspecialidad' => 2, 'IdEspecialidadSis' => '25', 'Descripcion' => 'ANATOMÍA PATOLÓGICA' ],
            [ 'IdEspecialidad' => 3, 'IdEspecialidadSis' => '26', 'Descripcion' => 'ANATOMÍA PATOLÓGICA ONCOLÓGICA' ],
            [ 'IdEspecialidad' => 4, 'IdEspecialidadSis' => '07', 'Descripcion' => 'ANESTESIOLOGÍA' ],
            [ 'IdEspecialidad' => 5, 'IdEspecialidadSis' => '27', 'Descripcion' => 'ANESTESIOLOGÍA CARDIOVASCULAR' ],
            [ 'IdEspecialidad' => 6, 'IdEspecialidadSis' => '28', 'Descripcion' => 'ANESTESIOLOGÍA OBSTÉTRICA' ],
            [ 'IdEspecialidad' => 7, 'IdEspecialidadSis' => '14', 'Descripcion' => 'CARDIOLOGÍA' ],
            [ 'IdEspecialidad' => 8, 'IdEspecialidadSis' => '29', 'Descripcion' => 'CARDIOLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 9, 'IdEspecialidadSis' => '83', 'Descripcion' => 'CARIELOGÍA Y ENDODONCIA' ],
            [ 'IdEspecialidad' => 10, 'IdEspecialidadSis' => '82', 'Descripcion' => 'CIRUGÍA BUCAL MÁXILO FACIAL' ],
            [ 'IdEspecialidad' => 11, 'IdEspecialidadSis' => '30', 'Descripcion' => 'CIRUGÍA DE CABEZA Y CUELLO/CIRUGÍA DE CABEZA Y CUELLO Y MAXILO FACIAL' ],
            [ 'IdEspecialidad' => 12, 'IdEspecialidadSis' => '31', 'Descripcion' => 'CIRUGÍA DE MANO' ],
            [ 'IdEspecialidad' => 13, 'IdEspecialidadSis' => '05', 'Descripcion' => 'CIRUGÍA GENERAL' ],
            [ 'IdEspecialidad' => 14, 'IdEspecialidadSis' => '33', 'Descripcion' => 'CIRUGÍA ONCOLÓGICA ABDOMINAL' ],
            [ 'IdEspecialidad' => 15, 'IdEspecialidadSis' => '34', 'Descripcion' => 'CIRUGÍA ONCOLÓGICA DE CABEZA Y CUELLO/CIRUGÍA DE CABEZA Y CUELLO ONCOLÓGICA' ],
            [ 'IdEspecialidad' => 16, 'IdEspecialidadSis' => '35', 'Descripcion' => 'CIRUGÍA ONCOLÓGICA DE MAMAS, TEJIDOS BLANDOS Y PIEL' ],
            [ 'IdEspecialidad' => 17, 'IdEspecialidadSis' => '32', 'Descripcion' => 'CIRUGÍA ONCOLÓGICA/CIRUGÍA GENERAL ONCOLÓGICA' ],
            [ 'IdEspecialidad' => 18, 'IdEspecialidadSis' => '36', 'Descripcion' => 'CIRUGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 19, 'IdEspecialidadSis' => '37', 'Descripcion' => 'CIRUGÍA PLÁSTICA/CIRUGÍA PLÁSTICA Y REPARADORA' ],
            [ 'IdEspecialidad' => 20, 'IdEspecialidadSis' => '38', 'Descripcion' => 'CIRUGÍA TORÁCICA Y CARDIOVASCULAR' ],
            [ 'IdEspecialidad' => 21, 'IdEspecialidadSis' => '39', 'Descripcion' => 'CUIDADOS INTENSIVOS EN PEDIATRÍA' ],
            [ 'IdEspecialidad' => 22, 'IdEspecialidadSis' => '09', 'Descripcion' => 'DERMATOLOGÍA' ],
            [ 'IdEspecialidad' => 23, 'IdEspecialidadSis' => '40', 'Descripcion' => 'DERMATOLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 24, 'IdEspecialidadSis' => '10', 'Descripcion' => 'ENDOCRINOLOGÍA' ],
            [ 'IdEspecialidad' => 25, 'IdEspecialidadSis' => '41', 'Descripcion' => 'ENDOCRINOLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 26, 'IdEspecialidadSis' => '92', 'Descripcion' => 'ESTOMATOLOGÍA DE PACIENTES ESPECIALES' ],
            [ 'IdEspecialidad' => 27, 'IdEspecialidadSis' => '16', 'Descripcion' => 'GASTROENTEROLOGÍA' ],
            [ 'IdEspecialidad' => 28, 'IdEspecialidadSis' => '42', 'Descripcion' => 'GASTROENTEROLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 29, 'IdEspecialidadSis' => '43', 'Descripcion' => 'GENÉTICA MÉDICA/GENÉTICA' ],
            [ 'IdEspecialidad' => 30, 'IdEspecialidadSis' => '44', 'Descripcion' => 'GERIATRÍA' ],
            [ 'IdEspecialidad' => 31, 'IdEspecialidadSis' => '45', 'Descripcion' => 'GESTIÓN EN SALUD/MEDICINA INTEGRAL Y GESTIÓN EN SALUD' ],
            [ 'IdEspecialidad' => 32, 'IdEspecialidadSis' => '46', 'Descripcion' => 'GINECOLOGÍA ONCOLÓGICA' ],
            [ 'IdEspecialidad' => 33, 'IdEspecialidadSis' => '03', 'Descripcion' => 'GINECOLOGÍA Y OBSTETRICIA' ],
            [ 'IdEspecialidad' => 34, 'IdEspecialidadSis' => '47', 'Descripcion' => 'GINECOLOGÍA Y OBSTETRICIA DE LA NIÑA Y ADOLESCENTE' ],
            [ 'IdEspecialidad' => 35, 'IdEspecialidadSis' => '22', 'Descripcion' => 'HEMATOLOGÍA CLÍNICA' ],
            [ 'IdEspecialidad' => 36, 'IdEspecialidadSis' => '48', 'Descripcion' => 'HEMATOLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 37, 'IdEspecialidadSis' => '23', 'Descripcion' => 'INFECTOLOGÍA (MEDICINA DE ENFERMEDADES INFECCIOSAS Y TROPICALES/INFECTOLOGÍA/ ENFERMEDADES INFECCIOSAS Y TROPICALES/MEDICINA DE INFECTOLOGÍA)' ],
            [ 'IdEspecialidad' => 38, 'IdEspecialidadSis' => '49', 'Descripcion' => 'INFECTOLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 39, 'IdEspecialidadSis' => '50', 'Descripcion' => 'INMUNOLOGÍA Y ALERGIA' ],
            [ 'IdEspecialidad' => 40, 'IdEspecialidadSis' => '51', 'Descripcion' => 'INMUNOREUMATOLOGÍA' ],
            [ 'IdEspecialidad' => 41, 'IdEspecialidadSis' => '53', 'Descripcion' => 'MEDICINA DE EMERGENCIAS Y DESASTRES' ],
            [ 'IdEspecialidad' => 42, 'IdEspecialidadSis' => '54', 'Descripcion' => 'MEDICINA DE REHABILITACIÓN/MEDICINA FÍSICA Y REHABILITACIÓN' ],
            [ 'IdEspecialidad' => 43, 'IdEspecialidadSis' => '52', 'Descripcion' => 'MEDICINA DEL ADOLESCENTE/ADOLESCENTOLOGÍA' ],
            [ 'IdEspecialidad' => 44, 'IdEspecialidadSis' => '55', 'Descripcion' => 'MEDICINA DEL DEPORTE' ],
            [ 'IdEspecialidad' => 45, 'IdEspecialidadSis' => '56', 'Descripcion' => 'MEDICINA FAMILIAR Y COMUNITARIA/MEDICINA FAMILIAR/MEDICINA GENERAL INTEGRAL - FAMILIAR' ],
            [ 'IdEspecialidad' => 46, 'IdEspecialidadSis' => '57', 'Descripcion' => 'MEDICINA FORENSE' ],
            [ 'IdEspecialidad' => 47, 'IdEspecialidadSis' => '59', 'Descripcion' => 'MEDICINA INTENSIVA' ],
            [ 'IdEspecialidad' => 48, 'IdEspecialidadSis' => '60', 'Descripcion' => 'MEDICINA INTENSIVA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 49, 'IdEspecialidadSis' => '61', 'Descripcion' => 'MEDICINA INTERNA' ],
            [ 'IdEspecialidad' => 50, 'IdEspecialidadSis' => '58', 'Descripcion' => 'MEDICINA LEGAL' ],
            [ 'IdEspecialidad' => 51, 'IdEspecialidadSis' => '62', 'Descripcion' => 'MEDICINA NUCLEAR' ],
            [ 'IdEspecialidad' => 52, 'IdEspecialidadSis' => '63', 'Descripcion' => 'MEDICINA OCUPACIONAL Y DEL MEDIO AMBIENTE/SALUD OCUPACIONAL' ],
            [ 'IdEspecialidad' => 53, 'IdEspecialidadSis' => '84', 'Descripcion' => 'MEDICINA Y PATOLOGÍA ESTOMATOLÓGICA' ],
            [ 'IdEspecialidad' => 54, 'IdEspecialidadSis' => '18', 'Descripcion' => 'NEFROLOGÍA' ],
            [ 'IdEspecialidad' => 55, 'IdEspecialidadSis' => '64', 'Descripcion' => 'NEFROLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 56, 'IdEspecialidadSis' => '20', 'Descripcion' => 'NEONATOLOGÍA' ],
            [ 'IdEspecialidad' => 57, 'IdEspecialidadSis' => '15', 'Descripcion' => 'NEUMOLOGÍA' ],
            [ 'IdEspecialidad' => 58, 'IdEspecialidadSis' => '65', 'Descripcion' => 'NEUMOLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 59, 'IdEspecialidadSis' => '66', 'Descripcion' => 'NEUROCIRUGÍA' ],
            [ 'IdEspecialidad' => 60, 'IdEspecialidadSis' => '67', 'Descripcion' => 'NEUROCIRUGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 61, 'IdEspecialidadSis' => '06', 'Descripcion' => 'NEUROLOGÍA' ],
            [ 'IdEspecialidad' => 62, 'IdEspecialidadSis' => '68', 'Descripcion' => 'NEUROLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 63, 'IdEspecialidadSis' => '91', 'Descripcion' => 'ODONTOLOGÍA FORENSE' ],
            [ 'IdEspecialidad' => 64, 'IdEspecialidadSis' => '85', 'Descripcion' => 'ODONTOPEDIATRÍA' ],
            [ 'IdEspecialidad' => 65, 'IdEspecialidadSis' => '04', 'Descripcion' => 'OFTALMOLOGÍA' ],
            [ 'IdEspecialidad' => 66, 'IdEspecialidadSis' => '69', 'Descripcion' => 'OFTALMOLOGÍA ONCOLÓGICA' ],
            [ 'IdEspecialidad' => 67, 'IdEspecialidadSis' => '70', 'Descripcion' => 'OFTALMOLOGÍA PEDIÁTRICA Y ESTRABISMO' ],
            [ 'IdEspecialidad' => 68, 'IdEspecialidadSis' => '17', 'Descripcion' => 'ONCOLOGÍA MÉDICA /MEDICINA ONCOLÓGICA' ],
            [ 'IdEspecialidad' => 69, 'IdEspecialidadSis' => '71', 'Descripcion' => 'ONCOLOGÍA PEDIÁTRICA' ],
            [ 'IdEspecialidad' => 70, 'IdEspecialidadSis' => '86', 'Descripcion' => 'ORTODONCIA Y ORTOPEDIA MAXILAR' ],
            [ 'IdEspecialidad' => 71, 'IdEspecialidadSis' => '12', 'Descripcion' => 'ORTOPEDIA Y TRAUMATOLOGÍA/TRAUMATOLOGÍA' ],
            [ 'IdEspecialidad' => 72, 'IdEspecialidadSis' => '13', 'Descripcion' => 'OTORRINOLARINGOLOGÍA' ],
            [ 'IdEspecialidad' => 73, 'IdEspecialidadSis' => '72', 'Descripcion' => 'PATOLOGÍA CLÍNICA' ],
            [ 'IdEspecialidad' => 74, 'IdEspecialidadSis' => '73', 'Descripcion' => 'PATOLOGÍA ONCOLÓGICA' ],
            [ 'IdEspecialidad' => 75, 'IdEspecialidadSis' => '08', 'Descripcion' => 'PEDIATRÍA' ],
            [ 'IdEspecialidad' => 76, 'IdEspecialidadSis' => '74', 'Descripcion' => 'PEDIATRÍA DE EMERGENCIAS Y DESASTRES' ],
            [ 'IdEspecialidad' => 77, 'IdEspecialidadSis' => '87', 'Descripcion' => 'PERIODONCIA' ],
            [ 'IdEspecialidad' => 78, 'IdEspecialidadSis' => '75', 'Descripcion' => 'PSIQUIATRÍA' ],
            [ 'IdEspecialidad' => 79, 'IdEspecialidadSis' => '76', 'Descripcion' => 'PSIQUIATRÍA DE ADICCIONES' ],
            [ 'IdEspecialidad' => 80, 'IdEspecialidadSis' => '77', 'Descripcion' => 'PSIQUIATRÍA DE NIÑOS Y ADOLESCENTES/PSIQUIATRÍA INFANTIL' ],
            [ 'IdEspecialidad' => 81, 'IdEspecialidadSis' => '78', 'Descripcion' => 'RADIOLOGÍA' ],
            [ 'IdEspecialidad' => 82, 'IdEspecialidadSis' => '88', 'Descripcion' => 'RADIOLOGÍA BUCAL Y MÁXILO FACIAL' ],
            [ 'IdEspecialidad' => 83, 'IdEspecialidadSis' => '79', 'Descripcion' => 'RADIOTERAPIA' ],
            [ 'IdEspecialidad' => 84, 'IdEspecialidadSis' => '89', 'Descripcion' => 'REHABILITACIÓN ORAL' ],
            [ 'IdEspecialidad' => 85, 'IdEspecialidadSis' => '21', 'Descripcion' => 'REUMATOLOGÍA' ],
            [ 'IdEspecialidad' => 86, 'IdEspecialidadSis' => '90', 'Descripcion' => 'SALUD PÚBLICA ESTOMATOLÓGICA' ],
            [ 'IdEspecialidad' => 87, 'IdEspecialidadSis' => '19', 'Descripcion' => 'UROLOGÍA' ],
            [ 'IdEspecialidad' => 88, 'IdEspecialidadSis' => '80', 'Descripcion' => 'UROLOGÍA ONCOLÓGICA' ],
            [ 'IdEspecialidad' => 89, 'IdEspecialidadSis' => '81', 'Descripcion' => 'UROLOGÍA PEDIÁTRICA' ],
        ];
    }
}
