<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TipoFinanciamientoRequest;
use Modules\Common\Http\Resources\TipoFinanciamientoResource;
use Modules\Facturacion\Models\TipoFinanciamiento;

class TipoFinanciamientoController extends Controller
{

    public function index(Request $request)
    {   
        $data = TipoFinanciamiento::with(['tipoConcepto','cajaTipoComprobante'])
                                    ->when($request->IdTipoFinanciamiento, function($q, $value){
                                        $q->where('IdTipoFinanciamiento','like',"%{$value}%");
                                    })
                                    ->when($request->Descripcion, function($q, $value){
                                        $q->where('Descripcion','like',"%{$value}%");
                                    })
                                    ->when($request->GeneraPago, function($q, $value){
                                        $q->where('generaPago','=',$value);
                                    })
                                    ->when($request->tipoVenta, function($q, $value){
                                        $q->where('tipoVenta','=',$value);
                                    })
                                    ->orderBy('IdTipoFinanciamiento')
                                    ->paginate($request->itemsPerPage);
        return TipoFinanciamientoResource::collection($data);
    }

    public function store(TipoFinanciamientoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $data= (new TipoFinanciamiento())->saveData($request);
            DB::connection('sigh')->commit();
            return new TipoFinanciamientoResource($data);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }
       
    }

    public function update(TipoFinanciamientoRequest $request, TipoFinanciamiento $tipoFinanciamiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $tipoFinanciamiento->saveData($request);
            DB::connection('sigh')->commit();
            return new TipoFinanciamientoResource($tipoFinanciamiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(TipoFinanciamiento $tipoFinanciamiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $tipoFinanciamiento->delete();
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
