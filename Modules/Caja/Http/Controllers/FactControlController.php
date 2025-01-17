<?php

namespace Modules\Caja\Http\Controllers;

use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Caja\Http\Resources\FactControlResource;
use Modules\Caja\Jobs\ComprobantePagoJob;
use Modules\Caja\Jobs\NotaCreditoJob;

class FactControlController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        return FactControlResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function show($id)
    {
        return view('caja::show');
    }

    public function store()
    {
        $data = HGJFacturacionElectronicaControl::where('enviado', 0)
            ->orWhere('procesado', 0)
            ->orderBy('id', 'asc')
            ->get();
        $data->each(function ($item) {
            if (($respuesta = $item->respuesta) && gettype($respuesta) == 'object') {
                if ($respuesta->success) {
                    $item->procesado = 1;
                    $item->enviado = 1;
                    $item->save();
                }
                if (\Illuminate\Support\Str::contains($respuesta->message, "ya se encuentra registrado")) {
                    $item->requestStatus();
                }
            }
            if (($respuesta = $item->respuesta) && (gettype($respuesta) == 'object' && $respuesta->success == false) || !$respuesta) {
                if ($item->tipo_operacion == 2) {
                    $job = new NotaCreditoJob($item->IdDevolucion);
                    dispatch($job);
                } else {
                    // $item->sendInvoice();
                    $job = new ComprobantePagoJob($item->idComprobantePago);
                    dispatch($job);
                }
            }
        });
        return response()->json("ok");
    }

    public function update(HGJFacturacionElectronicaControl $control)
    {
        $control->sendInvoice();
        return response()->json(FactControlResource::make($control->fresh()));
    }

    public function getData($request)
    {
        $query = HGJFacturacionElectronicaControl::select([
            "id",
            "id_tipo_comprobante",
            "idComprobantePago",
            "tipo_operacion",
            "fecha",
            "enviado",
            "procesado",
            "origen",
            "respuesta",
        ])
            ->with([
                "tipoOperacionModel",
                "tipoComprobante",
                "comprobante"
            ])
            ->OrderBy('id', 'desc');
        isset($request->sync) && $query->where('enviado', $request->sync);
        isset($request->procesado) && $query->where('procesado', $request->procesado);
        return $query;
    }
}
