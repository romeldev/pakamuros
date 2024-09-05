<?php

namespace Modules\Laboratorio\Http\Controllers;

use App\Models\Auditoria;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LabCommonController extends Controller
{

    public function BuscarPruebaTieneResultado(Request $request)
    {
        $search = (object)$request->param;
        $idAnali = $search->id_analisis;
        $idOrden = (int)$search->id_orden;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC PruebaTieneResultado ?,?", [$idAnali, $idOrden]);
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    //privates
    private function ServiciosSeleccionarPorId(Int $id)
    {
        return DB::connection("sqlsrv_sigh")->select("EXEC ServiciosSeleccionarPorId ?", [$id]);
    }
    private function MedicosXidEmpleado(Int $id)
    {
        return DB::connection("sqlsrv_sigh")->select("EXEC MedicosXidEmpleado ?", [$id]);
    }
    private function RegistrarMovimiento(String $MovTipo, Int $IdTipoConcepto, Int $IdUsuario, Int $IdLabEstado, Int $idPtoCarga)
    {
        $Fecha = Carbon::now()->format('Y-m-d H:i:s');
        $id = DB::connection("sqlsrv_sigh")->table('LabMovimiento')->insertGetId(
            [
                'MovTipo' => $MovTipo, 'IdTipoConcepto' => $IdTipoConcepto,
                'IdPuntoCarga' => $idPtoCarga, 'Fecha' =>  $Fecha,
                'IdUsuario' => $IdUsuario, 'IdLabEstado' => $IdLabEstado
            ]
        );
        return $id;
    }
}

