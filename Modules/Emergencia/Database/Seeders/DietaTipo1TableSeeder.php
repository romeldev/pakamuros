<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\DietaTipo1;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DietaTipo1TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.DietaTipo1::tableName().' ON');
        foreach($this->data() as $row)
        {
            DietaTipo1::updateOrCreate(
                [ 'IdDietaTipo1' => $row['IdDietaTipo1'] ],
                $row
            );
        }
        DB::unprepared('SET IDENTITY_INSERT '.DietaTipo1::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdDietaTipo1' => 1, 'IdDietaConsistencia' =>	1, 'Descripcion' =>	'HIPERCALORICA' ],
            [ 'IdDietaTipo1' => 2, 'IdDietaConsistencia' =>	1, 'Descripcion' =>	'HIPERPROTEICA' ],
            [ 'IdDietaTipo1' => 3, 'IdDietaConsistencia' =>	1, 'Descripcion' =>	'RICA EN FIBRA' ],
            [ 'IdDietaTipo1' => 4, 'IdDietaConsistencia' =>	2, 'Descripcion' =>	'RICA EN FIBRA' ],
            [ 'IdDietaTipo1' => 5, 'IdDietaConsistencia' =>	2, 'Descripcion' =>	'ASTRINGENTE' ],
            [ 'IdDietaTipo1' => 6, 'IdDietaConsistencia' =>	2, 'Descripcion' =>	'HIPALERGENICA' ],
            [ 'IdDietaTipo1' => 7, 'IdDietaConsistencia' =>	2, 'Descripcion' =>	'HIPOGLUCIDA' ],
            [ 'IdDietaTipo1' => 8, 'IdDietaConsistencia' =>	2, 'Descripcion' =>	'HIPOGRASA' ],
            [ 'IdDietaTipo1' => 9, 'IdDietaConsistencia' =>	2, 'Descripcion' =>	'HIPOSODICA' ],
            [ 'IdDietaTipo1' => 10, 'IdDietaConsistencia' => 2, 'Descripcion' => 'EN PREPARACION PARA COLONOSCOPIA' ],
            [ 'IdDietaTipo1' => 11, 'IdDietaConsistencia' => 2, 'Descripcion' => 'EN THEVENON' ],
            [ 'IdDietaTipo1' => 12, 'IdDietaConsistencia' => 2, 'Descripcion' => 'RENAL EN PREDIALISIS' ],
            [ 'IdDietaTipo1' => 13, 'IdDietaConsistencia' => 2, 'Descripcion' => 'RENAL EN DIALISIS' ],
            [ 'IdDietaTipo1' => 14, 'IdDietaConsistencia' => 2, 'Descripcion' => 'RENAL EN POSTDIALISIS' ],
            [ 'IdDietaTipo1' => 15, 'IdDietaConsistencia' => 3, 'Descripcion' => 'RICA EN FIBRA' ],
            [ 'IdDietaTipo1' => 16, 'IdDietaConsistencia' => 3, 'Descripcion' => 'ASTRINGENTE' ],
            [ 'IdDietaTipo1' => 17, 'IdDietaConsistencia' => 3, 'Descripcion' => 'HIPOALERGENICA' ],
            [ 'IdDietaTipo1' => 18, 'IdDietaConsistencia' => 3, 'Descripcion' => 'HIPOGLUCIDA' ],
            [ 'IdDietaTipo1' => 19, 'IdDietaConsistencia' => 3, 'Descripcion' => 'HIPOGRASA' ],
            [ 'IdDietaTipo1' => 20, 'IdDietaConsistencia' => 3, 'Descripcion' => 'HIPOSODICA' ],
            [ 'IdDietaTipo1' => 21, 'IdDietaConsistencia' => 3, 'Descripcion' => 'EN PREPARACION PARA COLONOSCOPIA' ],
            [ 'IdDietaTipo1' => 22, 'IdDietaConsistencia' => 3, 'Descripcion' => 'EN THEVENON' ],
            [ 'IdDietaTipo1' => 23, 'IdDietaConsistencia' => 3, 'Descripcion' => 'RENAL EN PREDIALISIS' ],
            [ 'IdDietaTipo1' => 24, 'IdDietaConsistencia' => 3, 'Descripcion' => 'RENAL EN DIALISIS' ],
            [ 'IdDietaTipo1' => 25, 'IdDietaConsistencia' => 3, 'Descripcion' => 'RENAL EN POSTDIALISIS' ],
            [ 'IdDietaTipo1' => 26, 'IdDietaConsistencia' => 4, 'Descripcion' => '6-8 MESES' ],
            [ 'IdDietaTipo1' => 27, 'IdDietaConsistencia' => 4, 'Descripcion' => '9-11 MESES' ],
            [ 'IdDietaTipo1' => 28, 'IdDietaConsistencia' => 4, 'Descripcion' => '> 1 AÑO' ],
            [ 'IdDietaTipo1' => 29, 'IdDietaConsistencia' => 5, 'Descripcion' => 'VIA ORAL' ],
            [ 'IdDietaTipo1' => 30, 'IdDietaConsistencia' => 5, 'Descripcion' => 'VIA GASTROTOMIA' ],
            [ 'IdDietaTipo1' => 31, 'IdDietaConsistencia' => 5, 'Descripcion' => 'VIA YEYUNOSTOMIA' ],
            [ 'IdDietaTipo1' => 32, 'IdDietaConsistencia' => 5, 'Descripcion' => 'VIA SNG/SOG' ],
            [ 'IdDietaTipo1' => 33, 'IdDietaConsistencia' => 6, 'Descripcion' => 'RESTRINGIDA' ],
            [ 'IdDietaTipo1' => 34, 'IdDietaConsistencia' => 6, 'Descripcion' => 'LACTANCIA MATERNA' ],
            [ 'IdDietaTipo1' => 35, 'IdDietaConsistencia' => 6, 'Descripcion' => 'FORMULA MATERNIZADA' ],
            [ 'IdDietaTipo1' => 36, 'IdDietaConsistencia' => 6, 'Descripcion' => 'FORMULA ENTERAL' ],
            [ 'IdDietaTipo1' => 37, 'IdDietaConsistencia' => 6, 'Descripcion' => 'AMPLIA' ],

        ];
    }
}
