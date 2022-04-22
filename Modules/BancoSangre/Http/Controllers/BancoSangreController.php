<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class BancoSangreController extends Controller
{
    const nElementosPagina = 10;
    public function resources(Request $request)
    {
        $cpt = $request->cpt;
        $filter = "dbo.FactCatalogoServicios.Codigo='$cpt'";
        $records = DB::connection("sqlsrv_sigh")->select("EXEC LabItemsCptSeleccionarXfiltro ?", [$filter]);
        return $records;
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        //$records = $this->getRecords($request->search);
        //return ['status' => 200, 'resultado' => $records->paginate($per_page)];
    }
    public function getRecords(Request $request)
    {
        $records = "data";
        return $records;
    }
}
