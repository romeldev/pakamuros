<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComprobanteController extends Controller
{
    public function buscarComprobante(Request $request)
    {
        $search = (object)$request->all();
        $serie = $search->serie;
        $correlativo = $search->nro_documento;
        $movimiento = DB::table('ox_movimientos_contenedor')
            ->where([['serie', '=', $serie], ['nro_documento', '=', $correlativo]])->first();
        if ($movimiento !== null) {
            throw new \Exception("Comprobante ya registrado");
        }
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC CajaComprobantePagoProductosPorNroSerieNroDocumento ?,?", [$serie, $correlativo]);
        if (count($resultado) === 0) {
            throw new \Exception("El comprobante ingresado no se encuentra registrado");
        }
        $resultado = collect($resultado);
        $resultado = $resultado->whereIn('IdProducto', [41190]);
        if (count($resultado) === 0) {
            throw new \Exception("El comprobante no esta asociado a consumo de oxigeno");
        }
        if (count($resultado->whereNotNull('IdCuentaAtencion')) > 0) {
            throw new \Exception("Este comprobante esta asociado al N° de cuenta " . $resultado[0]->IdCuentaAtencion);
        }
        $groups = $resultado->groupBy('idOrdenPago');
        $groupwithcount = $groups->mapWithKeys(function ($group, $key) {
            return
                [[
                    'idOrdenPago'        => $key, // $key is what we grouped by, it'll be constant by each  group of rows
                    'IdCuentaAtencion'   => $group[0]->IdCuentaAtencion,
                    'RazonSocial'        => $group[0]->RazonSocial,
                    'IdPaciente'         => $group[0]->IdPaciente,
                    'detalles'           => $group
                    //'lost' => $group->where('result', 'lost')->count(),
                ]];
        });
        $groupwithcount = count($groupwithcount) === 0 ? [] : $groupwithcount;
        return ['status' => 200, 'resultados' => $groupwithcount];
    }
}
