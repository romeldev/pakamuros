<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\RecetaEstado;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class EstadoRecetaTableSeeder extends Seeder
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
            $recetaEstado = RecetaEstado::find($row['idEstado']);
            if($recetaEstado) {
                $recetaEstado->update([
                    'Color' => $row['Color']
                ]);
            }
        }
    }

    public function data() {
        return [
            [ 'idEstado' => 0, 'Color' => '#F44336' ],
            [ 'idEstado' => 1, 'Color' => '#2196F3' ],
            [ 'idEstado' => 2, 'Color' => '#4CAF50' ],
            [ 'idEstado' => 3, 'Color' => '#FF9800' ],
        ];
    }
}
