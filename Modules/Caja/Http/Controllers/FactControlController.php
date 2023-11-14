<?php

namespace Modules\Caja\Http\Controllers;

use App\Jobs\NuevoComprobante;
use App\Jobs\NuevoComprobanteFarmacia;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Caja\Http\Resources\FactControlResource;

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
        $data = HGJFacturacionElectronicaControl::where('enviado', 0)->get();
        $data->each(function($item){
            if (isset($item->respuesta)){
                $respuesta = $item->respuesta;
                if (isset($respuesta->success) && $respuesta->success){
                    $item->procesado = 1;
                }
                $item->enviado = 1;
                $item->save();
            }else{
                if ($item->respuesta == 'FARMACIA'){
                    $job = new NuevoComprobanteFarmacia($item->idComprobantePago);
                }else{
                    $job = new NuevoComprobante($item->idComprobantePago);
                }
            }
        });
        return response()->json("ok");
    }

    public function getData($request){
        $query = HGJFacturacionElectronicaControl::select([
            "id",
            "id_tipo_comprobante",
            "idComprobantePago",
            "tipo_operacion",
            "fecha",
            "enviado",
            "procesado",
            "origen",
        ])
        ->with([
            "tipoOperacionModel",
            "tipoComprobante",
            "comprobante"
        ])
        ->OrderBy('id','desc');
        isset($request->sync) && $query->where('enviado', $request->sync );
        isset($request->procesado) && $query->where('procesado', $request->procesado );
        return $query;
    }

}
