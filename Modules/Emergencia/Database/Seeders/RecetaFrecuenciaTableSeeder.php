<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\RecetaFrecuencia;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class RecetaFrecuenciaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        RecetaFrecuencia::insert($this->data());
        // $this->call("OthersTableSeeder");
    }

    public function data() {
        return [
            [ 'Descripcion' => 'Personalizado', 'Factor' => null, 'SeCalcula' => false ],
            [ 'Descripcion' => 'C/ 2 Horas', 'Factor' => 2, 'SeCalcula' => true ],
            [ 'Descripcion' => 'C/ 4 Horas', 'Factor' => 4, 'SeCalcula' => true ],
            [ 'Descripcion' => 'C/ 6 Horas', 'Factor' => 6, 'SeCalcula' => true ],
            [ 'Descripcion' => 'C/ 8 Horas', 'Factor' => 8, 'SeCalcula' => true ],
            [ 'Descripcion' => 'C/ 12 Horas', 'Factor' => 12, 'SeCalcula' => true ],
            [ 'Descripcion' => 'C/ 24 Horas', 'Factor' => 24, 'SeCalcula' => true ],
        ];
    }
}
