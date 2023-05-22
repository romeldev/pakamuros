<?php

use App\SIGH\Models\Common\DiagnosticoHis;
use Illuminate\Database\Seeder;

class DiagnosticosHisTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = file_get_contents(base_path('docs/diagnosticos.json'));
        $items = json_decode($data, true)['items'];

        // $items = [
        //     [
        //         "descgenero" => "",
        //         "fgcronico" => 0,
        //         "descciex" => "COMORBILIDAD EN VACUNACIÓN",
        //         "minedad" => "2 Año(s)",
        //         "maxedad" => "150 Año(s)",
        //         "idsexo" => "",
        //         "lab5" => "",
        //         "clase1" => "1",
        //         "idciex" => "9999",
        //         // "idciex" => "A123",
        //         "fgciex" => "A",
        //         "lab3" => "",
        //         "lab4" => "",
        //         "lab1" => "",
        //         "fgtipdiag" => "",
        //         "lab2" => "",
        //     ]
        // ];

        foreach($items as $key => $item)
        {
            try {
                $item['IdTipoSexo'] = $this->calTipoSexo($item['idsexo']);

                $item['Codigo'] = $this->calCodigo($item['idciex']);
                $item['EdadMinDias'] = $this->calEdadDias($item['minedad']);
                $item['EdadMaxDias'] = $this->calEdadDias($item['maxedad']);
                $items[$key] = $item;
            } catch (\Exception $e) {
                dd($e->getMessage(), $item);
            }
        }

        $bloques = array_chunk($items, 100);
        DiagnosticoHis::truncate();
        foreach($bloques as $data) {
            DiagnosticoHis::insert($data);
        }
        // dd($items[0], $items[1], $items[2]);
    }

    public function calTipoSexo($value)
    {
        if($value=='M') return 1;
        if($value=='F') return 2;
        return null;
    }

    public function calCodigo($value)
    {
        return substr($value, 0, 3).'.'.substr($value, 3, strlen($value));
    }

    public function calEdadDias($value)
    {
        if(trim($value)=="") return null;

        $parts = explode(' ', $value);

        $edad = $parts[0];
        $tipo = $parts[1];

        if($tipo=='Año(s)') return $edad*365;

        if($tipo=='Mes(es)') return $edad*30;

        if($tipo=='Día(s)') return $edad;
    }
}
