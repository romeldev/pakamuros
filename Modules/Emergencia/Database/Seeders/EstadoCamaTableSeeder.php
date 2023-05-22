<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\EstadoCama;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class EstadoCamaTableSeeder extends Seeder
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
            $EstadoCama = EstadoCama::find($row['IdEstadoCama']);
            if($EstadoCama) {
                $EstadoCama->update([
                    'Color' => $row['Color']
                ]);
            }
        }
    }

    public function data() {
        return [
            [ 'IdEstadoCama' => 1, 'Color' => '#2196F3' ], 	//Disponible
            [ 'IdEstadoCama' => 2, 'Color' => '#9E9E9E' ], 	//Reservada
            [ 'IdEstadoCama' => 3, 'Color' => '#FF9800' ], 	//Ocupada
            [ 'IdEstadoCama' => 4, 'Color' => '#9E9E9E' ], 	//Necesita limpieza
            [ 'IdEstadoCama' => 5, 'Color' => '#9E9E9E' ], 	//Necesita reparación
            [ 'IdEstadoCama' => 6, 'Color' => '#9E9E9E' ], 	//No Disponible
        ];
    }
}
