<?php

namespace Modules\Inventario\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvResponsableAlmacenController extends Controller
{
    const nElementosPagina = 10;
    public function index(Request $request)
    {
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $search = (object) $request->all();
        $tipo = $search->tipo;
        $param = $search->param;
        $whereRaw = "1 = 1";

        if (strlen($param) > 0) {
            $whereRaw = " $tipo = '$param'";
        }
        $data = User::select('Empleados.IdEmpleado', 'DNI', DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS ApellidosNombres"))
            ->join(DB::raw("SISJAEN.dbo.inv_almacen_responsable AS alm_res"), 'Empleados.IdEmpleado', DB::raw("alm_res.id_empleado"))
            ->paginate($pageSize);
        return ['status' => 200, 'resultado' => $data];
    }
    public function listSelect()
    {
        $data =  User::select('Empleados.IdEmpleado', 'DNI', DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS nombre"))
            ->where('esActivo', '=', true)->orderByRaw('ApellidoPaterno, ApellidoMaterno, Nombres')
            ->get();
        return $data;
    }
}
