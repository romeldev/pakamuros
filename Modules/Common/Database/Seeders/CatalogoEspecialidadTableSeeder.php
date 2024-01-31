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
            [ 'IdEspecialidad' => 1, 'Descripcion' =>	'MEDICO GENERAL', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 2, 'Descripcion' =>	'MEDICO NEUMOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 3, 'Descripcion' =>	'MEDICO CARDIOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 4, 'Descripcion' =>	'MEDICO NEUROLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 5, 'Descripcion' =>	'MEDICO GASTROENTEROLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 6, 'Descripcion' =>	'MEDICO DERMATOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 7, 'Descripcion' =>	'MEDICO NEFROLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 8, 'Descripcion' =>	'MEDICO ONCOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 9, 'Descripcion' =>	'MEDICO PSIQUIATRA', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 10, 'Descripcion' =>	'MEDICO CIRUJANO GENERAL', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 11, 'Descripcion' =>	'MEDICO TRAUMATOLOGO ORTOPEDISTA', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 12, 'Descripcion' =>	'MEDICO OTORRINOLARINGOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 13, 'Descripcion' =>	'MEDICO OFTALMOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 14, 'Descripcion' =>	'MEDICO UROLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 15, 'Descripcion' =>	'MEDICO CIRUJANO ONCOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 16, 'Descripcion' =>	'MEDICO PATOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 17, 'Descripcion' =>	'MEDICO OTROS CIRUGIA', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 18, 'Descripcion' =>	'MEDICO PEDIATRA', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 19, 'Descripcion' =>	'MEDICO GINECO-OBSTETRA', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 20, 'Descripcion' =>	'MEDICO EPIDEMIOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 21, 'Descripcion' =>	'MEDICO RADIOLOGO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 22, 'Descripcion' =>	'MEDICO OTRAS ESPECIALIDADES', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 23, 'Descripcion' =>	'OBSTETRIZ', 'IdColegio' => 5 ],
            [ 'IdEspecialidad' => 24, 'Descripcion' =>	'NUTRICIONISTA', 'IdColegio' => 10 ],
            [ 'IdEspecialidad' => 25, 'Descripcion' =>	'ODONTOLOGO', 'IdColegio' => 3 ],
            [ 'IdEspecialidad' => 26, 'Descripcion' =>	'QUIMICO FARMACEUTICO', 'IdColegio' => 2 ],
            [ 'IdEspecialidad' => 27, 'Descripcion' =>	'RADIOTERAPEUTA', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 28, 'Descripcion' =>	'PSICOLOGO', 'IdColegio' => 8 ],
            [ 'IdEspecialidad' => 29, 'Descripcion' =>	'ENFERMERA (O)', 'IdColegio' => 6 ],
            [ 'IdEspecialidad' => 30, 'Descripcion' =>	'TECNOLOGO MEDICO', 'IdColegio' => 9 ],
            [ 'IdEspecialidad' => 31, 'Descripcion' =>	'BIOLOGO', 'IdColegio' => 4 ],
            [ 'IdEspecialidad' => 32, 'Descripcion' =>	'VETERINARIO', 'IdColegio' => 11 ],
            [ 'IdEspecialidad' => 33, 'Descripcion' =>	'ASISTENTA SOCIAL', 'IdColegio' => 7 ],
            [ 'IdEspecialidad' => 34, 'Descripcion' =>	'TECNICOS DE SALUD', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 35, 'Descripcion' =>	'TECNICAS DE ENFERMERIA', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 36, 'Descripcion' =>	'TECNICO DE LABORATORIO', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 37, 'Descripcion' =>	'TECNICO RADIOLOGO', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 38, 'Descripcion' =>	'TECNICO DENTAL', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 39, 'Descripcion' =>	'TECNICO SANEAMIENTO AMBIENTAL', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 40, 'Descripcion' =>	'AUXILIARES DE SALUD', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 41, 'Descripcion' =>	'OTROS TECNICOS Y AUXILIARES', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 42, 'Descripcion' =>	'OTROS NO ESPECIFICADOS', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 43, 'Descripcion' =>	'INTERNO DE MEDICINA', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 44, 'Descripcion' =>	'INTERNOS NO MEDICOS', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 45, 'Descripcion' =>	'SERUMISTA MEDICO', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 46, 'Descripcion' =>	'SERUMISTA ENFERMERA', 'IdColegio' => 6 ],
            [ 'IdEspecialidad' => 47, 'Descripcion' =>	'SERUMISTA ODONTOLOGO', 'IdColegio' => 3 ],
            [ 'IdEspecialidad' => 48, 'Descripcion' =>	'SERUMISTA OBSTETRIZ', 'IdColegio' => 5 ],
            [ 'IdEspecialidad' => 49, 'Descripcion' =>	'SERUMISTA SERVICIO SOCIAL', 'IdColegio' => 7 ],
            [ 'IdEspecialidad' => 50, 'Descripcion' =>	'SERUMISTA PSICOLOGO', 'IdColegio' => 8 ],
            [ 'IdEspecialidad' => 51, 'Descripcion' =>	'MEDICO RESIDENTE', 'IdColegio' => 1 ],
            [ 'IdEspecialidad' => 52, 'Descripcion' =>	'AGENTE COMUNITARIO', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 53, 'Descripcion' =>	'ESTADISTICO', 'IdColegio' => null ],
            [ 'IdEspecialidad' => 54, 'Descripcion' =>	'SERUMISTA QUIMICO FARMACEUTICO', 'IdColegio' => 2 ],
            [ 'IdEspecialidad' => 55, 'Descripcion' =>	'SERUMISTA NUTRICIONISTA', 'IdColegio' => 10 ],
            [ 'IdEspecialidad' => 56, 'Descripcion' =>	'SERUMISTA TECNOLOGO MEDICO', 'IdColegio' => 9 ],
            [ 'IdEspecialidad' => 57, 'Descripcion' =>	'SERUMISTA BIOLOGO', 'IdColegio' => 4 ],
            [ 'IdEspecialidad' => 58, 'Descripcion' =>	'SERUMISTA MEDICO VETERINARIO', 'IdColegio' => 11 ],
            [ 'IdEspecialidad' => 59, 'Descripcion' =>	'SERUMISTA INGENIERO SANITARIO', 'IdColegio' => 12 ],
            
        ];
    }
}
