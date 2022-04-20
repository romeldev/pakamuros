<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class BancoSangreController extends Controller
{
    const nElementosPagina = 10;
    public function resources(Request $request)
    {
        $records =
        return $records;
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request->search);
        return ['status' => 200, 'resultado' => $records->paginate($per_page)];
    }
    public function getRecords(Request $request)
    {
        $records =
        return $records;
    }
}
