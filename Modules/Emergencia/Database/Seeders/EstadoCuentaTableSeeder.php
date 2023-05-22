<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\EstadoCuenta;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class EstadoCuentaTableSeeder extends Seeder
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
            $estadoCuenta = EstadoCuenta::find($row['IdEstado']);
            if($estadoCuenta) {
                $estadoCuenta->update([
                    'Color' => $row['Color']
                ]);
            }
        }

    }

    public function data() {
        return [
            [ 'IdEstado' => 1, 'Color' => '#2196F3'],  	//Abierto
            [ 'IdEstado' => 4, 'Color' => '#8BC34A'],  	//Pagado
            [ 'IdEstado' => 5, 'Color' => '#9E9E9E'],  	//Cerrado
            [ 'IdEstado' => 9, 'Color' => '#F44336'],  	//Anulado
            [ 'IdEstado' => 10, 'Color' => '#4CAF50'], 	//Con Alta médica
            [ 'IdEstado' => 11, 'Color' => '#9E9E9E'], 	//Pendiente pago Seguros
            [ 'IdEstado' => 12, 'Color' => '#9E9E9E'], 	//No llega al Servicio Hosp
            [ 'IdEstado' => 13, 'Color' => '#9E9E9E'], 	//Cerrado automático
            [ 'IdEstado' => 14, 'Color' => '#4CAF50'], 	//Con Alta Adm,deuda y  Garante
            [ 'IdEstado' => 15, 'Color' => '#9E9E9E'], 	//ReembolsoParcial
        ];
    }
}
