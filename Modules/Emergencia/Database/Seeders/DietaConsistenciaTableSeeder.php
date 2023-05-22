<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\DietaConsistencia;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DietaConsistenciaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.DietaConsistencia::tableName().' ON');
        foreach($this->data() as $row)
        {
            DietaConsistencia::updateOrCreate(
                [ 'IdDietaConsistencia' => $row['IdDietaConsistencia'] ],
                $row
            );
        }
        DB::unprepared('SET IDENTITY_INSERT '.DietaConsistencia::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdDietaConsistencia' => 1, 'Descripcion' => 'COMPLETA' ],
            [ 'IdDietaConsistencia' => 2, 'Descripcion' => 'BLANDA' ],
            [ 'IdDietaConsistencia' => 3, 'Descripcion' => 'SEVERA' ],
            [ 'IdDietaConsistencia' => 4, 'Descripcion' => 'ALIMENTACION COMPLEMENTARIA' ],
            [ 'IdDietaConsistencia' => 5, 'Descripcion' => 'LICUADO' ],
            [ 'IdDietaConsistencia' => 6, 'Descripcion' => 'LIQUIDA' ],
            [ 'IdDietaConsistencia' => 7, 'Descripcion' => 'NUTRICION PARENTERAL' ],
            [ 'IdDietaConsistencia' => 8, 'Descripcion' => 'NPO (NADA POR VIA ORAL)' ],
        ];
    }
}
