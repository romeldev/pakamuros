<?php

namespace App\Imports\Mantenimiento;

use App\Modules\CentroQuirurgico\Models\FactCatalogoServicios;
use App\Models\Log;
use App\Models\Mantenimiento\FactCatalogoServiciosPtos;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class CatalogoServicios implements ToCollection
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $action = "crear";
            try {
                if ($idProducto = FactCatalogoServicios::where('Codigo', (string)$row[1])->value('IdProducto')) {
                    if ($model = FactCatalogoServiciosPtos::where([['idPuntoCarga', $row[0]], ['idProducto', $idProducto]])->first()) {
                        $model->EsPreVenta = (string)$row[2];
                        $model->save();
                        $action = "actualizar";
                    } else {
                        $model = FactCatalogoServiciosPtos::create([
                            'idPuntoCarga' => $row[0],
                            'idProducto' => $idProducto,
                            'EsPreVenta' => (string)$row[2]
                        ]);
                        $action = "crear";
                    }
                }else{
                    Log::crear($action,"FactCatalogoServiciosPtos",(string)$row[1],"No se encontro el codigo");
                }
            } catch (\Throwable $th) {
               Log::crear($action,"FactCatalogoServiciosPtos",(string)$row[1],$th->getMessage());
            }
            //DB::connection('sqlsrv_sigh')->select('exec FactCatalogoServiciosPtosAgregar(?,?,?)',array($row[0],$row[1],$row[2]));
        }
    }
}
