<?php

namespace Modules\SIGA\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SIGA\Models\base\DetallePedido;
use Modules\SIGA\Models\base\Pedido;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            if (!function_exists($func)) {
                return $this->$func($request);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function findOrdenCompra(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'AnoEjec' => 'required|integer',
            'NroPedido' => 'required',
            'CentroCosto' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $pedido = DetallePedido::query()
            ->with(['Bien'])
            ->where('ANO_EJE', $request->AnoEjec)
            ->where('NRO_PEDIDO', $request->NroPedido)
            // ->where('CENTRO_COSTO', $request->CentroCosto)
            ->get();
        dd($pedido->toArray());
    }
}
