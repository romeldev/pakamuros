<?php

namespace Modules\HL7\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function findCuenta(Request $request)
    {
        $atencion = \App\Models\Atencion::where('IdCuentaAtencion', $request->IdCuenta)
            ->with([
                'RecetasServ' => function ($query) {
                    $query->where('IdPuntoCarga', 21);
                },
            ])
            ->first();
        // dd($atencion);
        return \Modules\HL7\Http\Resources\AtencionShowResource::make($atencion);
    }
}
