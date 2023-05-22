<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Common\Dieta;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DietaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        foreach($this->data() as $row) {
            $dieta = Dieta::find($row['IdDieta']);
            !$dieta && $dieta = new Dieta();

            $dieta->Descripcion = $row['Descripcion'];
            $dieta->save();
        }

    }

    public function data() {
        return [
            [ 'IdDieta' => 1, 'Descripcion' => 'DIETA COMPLETA' ],
            [ 'IdDieta' => 2, 'Descripcion' => 'DIETA HIPERPROTEICA' ],
            [ 'IdDieta' => 3, 'Descripcion' => 'DIETA BLANDA' ],
            [ 'IdDieta' => 4, 'Descripcion' => 'DIETA BLANDA SEVERA' ],
            [ 'IdDieta' => 5, 'Descripcion' => 'DIETA HIPOSODICA' ],
            [ 'IdDieta' => 6, 'Descripcion' => 'DIETA HIPGRASA' ],
            [ 'IdDieta' => 7, 'Descripcion' => 'DIETA PARA DIABETICO' ],
            [ 'IdDieta' => 8, 'Descripcion' => 'DIETA RENAL' ],
            [ 'IdDieta' => 9, 'Descripcion' => 'DIETA HIPOALERGICA' ],
            [ 'IdDieta' => 10, 'Descripcion' => 'DIETA ATRAUMATICA' ],
            [ 'IdDieta' => 11, 'Descripcion' => 'DIETA LIQUIDA AMPLIA' ],
            [ 'IdDieta' => 12, 'Descripcion' => 'DIETA LIQUIDA RESTRINGIDA' ],
            [ 'IdDieta' => 13, 'Descripcion' => 'DIETA LICUADA' ],
            [ 'IdDieta' => 14, 'Descripcion' => 'ALIMENTACION COMPLEMENTARIA' ],
            [ 'IdDieta' => 15, 'Descripcion' => 'DIETA THWVENON' ],
        ];
    }
}
