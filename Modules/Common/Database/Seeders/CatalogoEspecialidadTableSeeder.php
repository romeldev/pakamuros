<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\CatalogoProfesion;

class CatalogoProfesionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.CatalogoProfesion::tableName().' ON');
        
        foreach($this->data() as $row) {
            CatalogoProfesion::updateOrCreate([
                'IdProfesion' => $row['IdProfesion']
            ], $row);
        }

        DB::unprepared('SET IDENTITY_INSERT '.CatalogoProfesion::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdProfesion' => 1, 'Descripcion' =>	'MEDICO GENERAL', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 2, 'Descripcion' =>	'MEDICO NEUMOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 3, 'Descripcion' =>	'MEDICO CARDIOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 4, 'Descripcion' =>	'MEDICO NEUROLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 5, 'Descripcion' =>	'MEDICO GASTROENTEROLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 6, 'Descripcion' =>	'MEDICO DERMATOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 7, 'Descripcion' =>	'MEDICO NEFROLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 8, 'Descripcion' =>	'MEDICO ONCOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 9, 'Descripcion' =>	'MEDICO PSIQUIATRA', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 10, 'Descripcion' =>	'MEDICO CIRUJANO GENERAL', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 11, 'Descripcion' =>	'MEDICO TRAUMATOLOGO ORTOPEDISTA', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 12, 'Descripcion' =>	'MEDICO OTORRINOLARINGOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 13, 'Descripcion' =>	'MEDICO OFTALMOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 14, 'Descripcion' =>	'MEDICO UROLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 15, 'Descripcion' =>	'MEDICO CIRUJANO ONCOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 16, 'Descripcion' =>	'MEDICO PATOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 17, 'Descripcion' =>	'MEDICO OTROS CIRUGIA', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 18, 'Descripcion' =>	'MEDICO PEDIATRA', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 19, 'Descripcion' =>	'MEDICO GINECO-OBSTETRA', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 20, 'Descripcion' =>	'MEDICO EPIDEMIOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 21, 'Descripcion' =>	'MEDICO RADIOLOGO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 22, 'Descripcion' =>	'MEDICO OTRAS ESPECIALIDADES', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 23, 'Descripcion' =>	'OBSTETRIZ', 'IdColegio' => 5 ],
            [ 'IdProfesion' => 24, 'Descripcion' =>	'NUTRICIONISTA', 'IdColegio' => 10 ],
            [ 'IdProfesion' => 25, 'Descripcion' =>	'ODONTOLOGO', 'IdColegio' => 3 ],
            [ 'IdProfesion' => 26, 'Descripcion' =>	'QUIMICO FARMACEUTICO', 'IdColegio' => 2 ],
            [ 'IdProfesion' => 27, 'Descripcion' =>	'RADIOTERAPEUTA', 'IdColegio' => null ],
            [ 'IdProfesion' => 28, 'Descripcion' =>	'PSICOLOGO', 'IdColegio' => 8 ],
            [ 'IdProfesion' => 29, 'Descripcion' =>	'ENFERMERA (O)', 'IdColegio' => 6 ],
            [ 'IdProfesion' => 30, 'Descripcion' =>	'TECNOLOGO MEDICO', 'IdColegio' => 9 ],
            [ 'IdProfesion' => 31, 'Descripcion' =>	'BIOLOGO', 'IdColegio' => 4 ],
            [ 'IdProfesion' => 32, 'Descripcion' =>	'VETERINARIO', 'IdColegio' => 11 ],
            [ 'IdProfesion' => 33, 'Descripcion' =>	'ASISTENTA SOCIAL', 'IdColegio' => 7 ],
            [ 'IdProfesion' => 34, 'Descripcion' =>	'TECNICOS DE SALUD', 'IdColegio' => null ],
            [ 'IdProfesion' => 35, 'Descripcion' =>	'TECNICAS DE ENFERMERIA', 'IdColegio' => null ],
            [ 'IdProfesion' => 36, 'Descripcion' =>	'TECNICO DE LABORATORIO', 'IdColegio' => null ],
            [ 'IdProfesion' => 37, 'Descripcion' =>	'TECNICO RADIOLOGO', 'IdColegio' => null ],
            [ 'IdProfesion' => 38, 'Descripcion' =>	'TECNICO DENTAL', 'IdColegio' => null ],
            [ 'IdProfesion' => 39, 'Descripcion' =>	'TECNICO SANEAMIENTO AMBIENTAL', 'IdColegio' => null ],
            [ 'IdProfesion' => 40, 'Descripcion' =>	'AUXILIARES DE SALUD', 'IdColegio' => null ],
            [ 'IdProfesion' => 41, 'Descripcion' =>	'OTROS TECNICOS Y AUXILIARES', 'IdColegio' => null ],
            [ 'IdProfesion' => 42, 'Descripcion' =>	'OTROS NO ESPECIFICADOS', 'IdColegio' => null ],
            [ 'IdProfesion' => 43, 'Descripcion' =>	'INTERNO DE MEDICINA', 'IdColegio' => null ],
            [ 'IdProfesion' => 44, 'Descripcion' =>	'INTERNOS NO MEDICOS', 'IdColegio' => null ],
            [ 'IdProfesion' => 45, 'Descripcion' =>	'SERUMISTA MEDICO', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 46, 'Descripcion' =>	'SERUMISTA ENFERMERA', 'IdColegio' => 6 ],
            [ 'IdProfesion' => 47, 'Descripcion' =>	'SERUMISTA ODONTOLOGO', 'IdColegio' => 3 ],
            [ 'IdProfesion' => 48, 'Descripcion' =>	'SERUMISTA OBSTETRIZ', 'IdColegio' => 5 ],
            [ 'IdProfesion' => 49, 'Descripcion' =>	'SERUMISTA SERVICIO SOCIAL', 'IdColegio' => 7 ],
            [ 'IdProfesion' => 50, 'Descripcion' =>	'SERUMISTA PSICOLOGO', 'IdColegio' => 8 ],
            [ 'IdProfesion' => 51, 'Descripcion' =>	'MEDICO RESIDENTE', 'IdColegio' => 1 ],
            [ 'IdProfesion' => 52, 'Descripcion' =>	'AGENTE COMUNITARIO', 'IdColegio' => null ],
            [ 'IdProfesion' => 53, 'Descripcion' =>	'ESTADISTICO', 'IdColegio' => null ],
            [ 'IdProfesion' => 54, 'Descripcion' =>	'SERUMISTA QUIMICO FARMACEUTICO', 'IdColegio' => 2 ],
            [ 'IdProfesion' => 55, 'Descripcion' =>	'SERUMISTA NUTRICIONISTA', 'IdColegio' => 10 ],
            [ 'IdProfesion' => 56, 'Descripcion' =>	'SERUMISTA TECNOLOGO MEDICO', 'IdColegio' => 9 ],
            [ 'IdProfesion' => 57, 'Descripcion' =>	'SERUMISTA BIOLOGO', 'IdColegio' => 4 ],
            [ 'IdProfesion' => 58, 'Descripcion' =>	'SERUMISTA MEDICO VETERINARIO', 'IdColegio' => 11 ],
            [ 'IdProfesion' => 59, 'Descripcion' =>	'SERUMISTA INGENIERO SANITARIO', 'IdColegio' => 12 ],
        ];
    }
}
