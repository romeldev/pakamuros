<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\DietaTipoRacion;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DietaTipoRacionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.DietaTipoRacion::tableName().' ON');
        foreach($this->data() as $row)
        {
            DietaTipoRacion::updateOrCreate(
                [ 'IdDietaTipoRacion' => $row['IdDietaTipoRacion'] ],
                $row
            );
        }
        DB::unprepared('SET IDENTITY_INSERT '.DietaTipoRacion::tableName().' OFF');

    }

    public function data()
    {
        return [
            [ 'IdDietaTipoRacion' => 1, 'Descripcion' => 'DESAYUNO' ],
            [ 'IdDietaTipoRacion' => 2, 'Descripcion' => 'ALMUERZO' ],
            [ 'IdDietaTipoRacion' => 3, 'Descripcion' => 'CENA' ],
            [ 'IdDietaTipoRacion' => 4, 'Descripcion' => 'MEDIA MAÑANA' ],
            [ 'IdDietaTipoRacion' => 5, 'Descripcion' => 'MEDIA TARDE' ],
            [ 'IdDietaTipoRacion' => 6, 'Descripcion' => 'MEDIA CENA' ],
        ];
    }
}
