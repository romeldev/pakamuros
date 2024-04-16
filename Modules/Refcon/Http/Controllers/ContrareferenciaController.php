<?php

namespace Modules\Refcon\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Http\Requests\ContrareferenciaRequest;
use Modules\Refcon\Http\Resources\ContrareferenciaResource;
use Modules\Refcon\Http\Resources\ContrareferenciaShowResource;
use Modules\Refcon\Models\Contrareferencia;

class ContrareferenciaController extends Controller
{
    public function index(Request $request)
    {   
        $data = Contrareferencia::query()
            ->with([
                'Atencion.Cuenta',
                'EstabOrigen',
                'EstabDestino',
                'Especialidad',
                'Paciente',
                'EstadoContrareferencia',
                'Paciente',
            ])
            ->when($request->BuscarPor=='Numero' && $request->BuscarTexto, function($query) use ($request){
                $query->where('Numero', $request->BuscarTexto);
            })
            ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query) use ($request){
                $query->whereHas('Atencion', function($query) use ($request){
                    $query->where('IdCuentaAtencion', $request->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function($query) use ($request){
                $query->whereHas('Paciente', function($query) use ($request){
                    $query->where('NroHistoria', $request->BuscarTexto);
                });
            })
            ->when(trim($request->IdEstado)!=='', function($query) use ($request){
                $query->where('IdEstado', $request->IdEstado);
            })
            ->orderBy('IdContrareferencia', 'desc')
            ->paginate($request->itemsPerPage?? 10);

        return ContrareferenciaResource::collection($data);
    }

    public function store(ContrareferenciaRequest $request)
    {
        DB::beginTransaction();
        try {
            $contrareferencia = (new Contrareferencia())->saveData($request);

            if($request->Enviar) {
                $res = $contrareferencia->enviar();
                if($res['success']==false) {
                    DB::rollBack();
                    return response()->json($res, 5001);
                }
            }

            // return new ContrareferenciaResource($contrareferencia);
            DB::commit();
            return new ContrareferenciaResource($contrareferencia);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ContrareferenciaRequest $request, Contrareferencia $contrareferencia)
    {
        DB::beginTransaction();
        try {
            $contrareferencia->saveData($request);
            // return new ContrareferenciaResource($contrareferencia);
            DB::commit();
            return new ContrareferenciaResource($contrareferencia);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Contrareferencia $contrareferencia)
    {
        return new ContrareferenciaShowResource($contrareferencia);
    }

    public function trama(Contrareferencia $contrareferencia)
    {
        return response()->json($contrareferencia->trama);
    }

    public function destroy(Request $request, Contrareferencia $contrareferencia)
    {
        DB::beginTransaction();
        try {
            $deleted = $contrareferencia->deleteData($request);
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
