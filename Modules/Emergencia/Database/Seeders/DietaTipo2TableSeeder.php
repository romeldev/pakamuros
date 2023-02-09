<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\DietaTipo2;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DietaTipo2TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.DietaTipo2::tableName().' ON');
        foreach($this->data() as $row)
        {
            DietaTipo2::updateOrCreate(
                [ 'IdDietaTipo2' => $row['IdDietaTipo2'] ],
                $row
            );
        }
        DB::unprepared('SET IDENTITY_INSERT '.DietaTipo2::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdDietaTipo2' => 1, 'IdDietaTipo1' => 1, 'Descripcion' => 'RICA EN FIBRA' ],
            [ 'IdDietaTipo2' => 2, 'IdDietaTipo1' => 1, 'Descripcion' => 'ASTRINGENTE' ],
            [ 'IdDietaTipo2' => 3, 'IdDietaTipo1' => 1, 'Descripcion' => 'HIPOALERGENICA' ],
            [ 'IdDietaTipo2' => 4, 'IdDietaTipo1' => 1, 'Descripcion' => 'HIPOGLUCIDA' ],
            [ 'IdDietaTipo2' => 5, 'IdDietaTipo1' => 1, 'Descripcion' => 'HIPOGRASA' ],
            [ 'IdDietaTipo2' => 6, 'IdDietaTipo1' => 1, 'Descripcion' => 'HIPOSODICA' ],
            [ 'IdDietaTipo2' => 7, 'IdDietaTipo1' => 1, 'Descripcion' => 'EN PREPARACION PARA COLONOSCOPIA' ],
            [ 'IdDietaTipo2' => 8, 'IdDietaTipo1' => 1, 'Descripcion' => 'EN THEVENON' ],
            [ 'IdDietaTipo2' => 9, 'IdDietaTipo1' => 1, 'Descripcion' => 'RENAL EN PREDIALISIS' ],
            [ 'IdDietaTipo2' => 10, 'IdDietaTipo1' => 1, 'Descripcion' => 'RENAL EN DIALISIS' ],
            [ 'IdDietaTipo2' => 11, 'IdDietaTipo1' => 1, 'Descripcion' => 'RENAL EN POSTDIALISIS' ],
            [ 'IdDietaTipo2' => 12, 'IdDietaTipo1' => 1, 'Descripcion' => '6-8 MESES' ],
            [ 'IdDietaTipo2' => 13, 'IdDietaTipo1' => 1, 'Descripcion' => '9-11 MESES' ],
            [ 'IdDietaTipo2' => 14, 'IdDietaTipo1' => 1, 'Descripcion' => '> 1 AÑO' ],
            [ 'IdDietaTipo2' => 15, 'IdDietaTipo1' => 1, 'Descripcion' => 'VIA ORAL' ],
            [ 'IdDietaTipo2' => 16, 'IdDietaTipo1' => 1, 'Descripcion' => 'VIA GASTRONOMIA' ],
            [ 'IdDietaTipo2' => 17, 'IdDietaTipo1' => 1, 'Descripcion' => 'VIA YEYUNOSTOMIA' ],
            [ 'IdDietaTipo2' => 18, 'IdDietaTipo1' => 1, 'Descripcion' => 'RESTRINGIDA' ],
            [ 'IdDietaTipo2' => 19, 'IdDietaTipo1' => 1, 'Descripcion' => 'LACTANCIA MATERNA' ],
            [ 'IdDietaTipo2' => 20, 'IdDietaTipo1' => 1, 'Descripcion' => 'FORMULA MATERNIZADA' ],
            [ 'IdDietaTipo2' => 21, 'IdDietaTipo1' => 1, 'Descripcion' => 'FORMULA ENTERA' ],
            [ 'IdDietaTipo2' => 22, 'IdDietaTipo1' => 1, 'Descripcion' => 'AMPLIA' ],
            [ 'IdDietaTipo2' => 23, 'IdDietaTipo1' => 1, 'Descripcion' => 'VIA SNG/SOG' ],
            [ 'IdDietaTipo2' => 24, 'IdDietaTipo1' => 2, 'Descripcion' => 'HIPERCALORICA' ],
            [ 'IdDietaTipo2' => 25, 'IdDietaTipo1' => 2, 'Descripcion' => 'ASTRINGENTE' ],
            [ 'IdDietaTipo2' => 26, 'IdDietaTipo1' => 2, 'Descripcion' => 'HIPOALERGENICA' ],
            [ 'IdDietaTipo2' => 27, 'IdDietaTipo1' => 2, 'Descripcion' => 'HIPOGLUCIDA' ],
            [ 'IdDietaTipo2' => 28, 'IdDietaTipo1' => 2, 'Descripcion' => 'HIPOGRASA' ],
            [ 'IdDietaTipo2' => 29, 'IdDietaTipo1' => 2, 'Descripcion' => 'HIPOSODICA' ],
            [ 'IdDietaTipo2' => 30, 'IdDietaTipo1' => 2, 'Descripcion' => 'EN PREPARACION PARA COLONOSCOPIA' ],
            [ 'IdDietaTipo2' => 31, 'IdDietaTipo1' => 2, 'Descripcion' => 'EN THEVENON' ],
            [ 'IdDietaTipo2' => 32, 'IdDietaTipo1' => 2, 'Descripcion' => 'RENAL EN PREDIALISIS' ],
            [ 'IdDietaTipo2' => 33, 'IdDietaTipo1' => 2, 'Descripcion' => 'RENAL EN DIALISIS' ],
            [ 'IdDietaTipo2' => 34, 'IdDietaTipo1' => 2, 'Descripcion' => 'RENAL EN POSTDIALISIS' ],
            [ 'IdDietaTipo2' => 35, 'IdDietaTipo1' => 2, 'Descripcion' => '6-8 MESES' ],
            [ 'IdDietaTipo2' => 36, 'IdDietaTipo1' => 2, 'Descripcion' => '9-11 MESES' ],
            [ 'IdDietaTipo2' => 37, 'IdDietaTipo1' => 2, 'Descripcion' => '> 1 AÑO' ],
            [ 'IdDietaTipo2' => 38, 'IdDietaTipo1' => 2, 'Descripcion' => 'VIA ORAL' ],
            [ 'IdDietaTipo2' => 39, 'IdDietaTipo1' => 2, 'Descripcion' => 'VIA GASTRONOMIA' ],
            [ 'IdDietaTipo2' => 40, 'IdDietaTipo1' => 2, 'Descripcion' => 'VIA YEYUNOSTOMIA' ],
            [ 'IdDietaTipo2' => 41, 'IdDietaTipo1' => 2, 'Descripcion' => 'RESTRINGIDA' ],
            [ 'IdDietaTipo2' => 42, 'IdDietaTipo1' => 2, 'Descripcion' => 'LACTANCIA MATERNA' ],
            [ 'IdDietaTipo2' => 43, 'IdDietaTipo1' => 2, 'Descripcion' => 'FORMULA MATERNIZADA' ],
            [ 'IdDietaTipo2' => 44, 'IdDietaTipo1' => 2, 'Descripcion' => 'FORMULA ENTERA' ],
            [ 'IdDietaTipo2' => 45, 'IdDietaTipo1' => 2, 'Descripcion' => 'AMPLIA' ],
            [ 'IdDietaTipo2' => 46, 'IdDietaTipo1' => 2, 'Descripcion' => 'VIA SNG/SOG' ],
            [ 'IdDietaTipo2' => 47, 'IdDietaTipo1' => 3, 'Descripcion' => 'HIPERCALORICA' ],
            [ 'IdDietaTipo2' => 48, 'IdDietaTipo1' => 3, 'Descripcion' => 'ASTRINGENTE' ],
            [ 'IdDietaTipo2' => 49, 'IdDietaTipo1' => 3, 'Descripcion' => 'HIPOALERGENICA' ],
            [ 'IdDietaTipo2' => 50, 'IdDietaTipo1' => 3, 'Descripcion' => 'HIPOGLUCIDA' ],
            [ 'IdDietaTipo2' => 51, 'IdDietaTipo1' => 3, 'Descripcion' => 'HIPOGRASA' ],
            [ 'IdDietaTipo2' => 52, 'IdDietaTipo1' => 3, 'Descripcion' => 'HIPOSODICA' ],
            [ 'IdDietaTipo2' => 53, 'IdDietaTipo1' => 3, 'Descripcion' => 'EN PREPARACION PARA COLONOSCOPIA' ],
            [ 'IdDietaTipo2' => 54, 'IdDietaTipo1' => 3, 'Descripcion' => 'EN THEVENON' ],
            [ 'IdDietaTipo2' => 55, 'IdDietaTipo1' => 3, 'Descripcion' => 'RENAL EN PREDIALISIS' ],
            [ 'IdDietaTipo2' => 56, 'IdDietaTipo1' => 3, 'Descripcion' => 'RENAL EN DIALISIS' ],
            [ 'IdDietaTipo2' => 57, 'IdDietaTipo1' => 3, 'Descripcion' => 'RENAL EN POSTDIALISIS' ],
            [ 'IdDietaTipo2' => 58, 'IdDietaTipo1' => 3, 'Descripcion' => '6-8 MESES' ],
            [ 'IdDietaTipo2' => 59, 'IdDietaTipo1' => 3, 'Descripcion' => '9-11 MESES' ],
            [ 'IdDietaTipo2' => 60, 'IdDietaTipo1' => 3, 'Descripcion' => '> 1 AÑO' ],
            [ 'IdDietaTipo2' => 61, 'IdDietaTipo1' => 3, 'Descripcion' => 'VIA ORAL' ],
            [ 'IdDietaTipo2' => 62, 'IdDietaTipo1' => 3, 'Descripcion' => 'VIA GASTRONOMIA' ],
            [ 'IdDietaTipo2' => 63, 'IdDietaTipo1' => 3, 'Descripcion' => 'VIA YEYUNOSTOMIA' ],
            [ 'IdDietaTipo2' => 64, 'IdDietaTipo1' => 3, 'Descripcion' => 'RESTRINGIDA' ],
            [ 'IdDietaTipo2' => 65, 'IdDietaTipo1' => 3, 'Descripcion' => 'LACTANCIA MATERNA' ],
            [ 'IdDietaTipo2' => 66, 'IdDietaTipo1' => 3, 'Descripcion' => 'FORMULA MATERNIZADA' ],
            [ 'IdDietaTipo2' => 67, 'IdDietaTipo1' => 3, 'Descripcion' => 'FORMULA ENTERA' ],
            [ 'IdDietaTipo2' => 68, 'IdDietaTipo1' => 3, 'Descripcion' => 'AMPLIA' ],
            [ 'IdDietaTipo2' => 69, 'IdDietaTipo1' => 3, 'Descripcion' => 'VIA SNG/SOG' ],
        ];
    }
}
