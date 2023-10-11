<?php

namespace Modules\ConsultaExterna\Database\Seeders;

use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class EstadoAtencionSeeder extends Seeder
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
            $estadoCuenta = EstadoAtencion::find($row['IdEstado']);
            if($estadoCuenta) {
                $estadoCuenta->update([
                    'Color' => $row['Color']
                ]);
            }
        }
    }

    public function data() {
        return [
            [ 'IdEstado' => 0, 'Color' => '#F44336'],  	//Anulado
            [ 'IdEstado' => 1, 'Color' => '#2196F3'],  	//Registrado
            [ 'IdEstado' => 2, 'Color' => '#9E9E9E'],  	//Cerrado
            [ 'IdEstado' => 3, 'Color' => '#9E9E9E'],  	//Ausente
        ];
    }
}
