<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TipoDocumento;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TipoDocumentoRequest;
use Modules\Common\Http\Resources\TipoDocumentoResource;

class TipoDocumentoController extends Controller
{
    public function index(Request $request)
    {
        $data = TipoDocumento::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->when($request->Codigo, function ($query, $value) {
                return $query->where('Codigo', 'like', "%$value%");
            })
            ->orderBy('IdDocIdentidad') //kldfjkldfkldf
            ->paginate($request->itemsPerPage?? 10);

        return TipoDocumentoResource::collection($data);
    }

    public function store(TipoDocumentoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $tipodocumento = TipoDocumento::create($request->only('IdDocIdentidad', 'Codigo',
                             'Descripcion', 'CodigoSUNASA', 'CodigoSIS', 'CodigoHIS', 'CodigoRefcon', 'CodigoDiabetes', 'CodigoPKC', 'CodigoSuSalud'));
            // // return new TipoDocumentoResource($tipodocumento);
            //$tipodocumento = (new TipoDocumento())->saveData($request);
            DB::connection('sigh')->commit();
            return new TipoDocumentoResource($tipodocumento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TipoDocumentoRequest $request, TipoDocumento $tipodocumento)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $tipodocumento->saveData($request);
            DB::connection('sigh')->commit();
            return new TipoDocumentoResource($tipodocumento);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(TipoDocumento $tipodocumento)
    {
        return new TipoDocumentoResource($tipodocumento);
    }

    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = TipoDocumento::where('IdDocIdentidad', $id)->delete();

            if ($deleted) {
                return response()->json(['message' => 'Registro eliminado con éxito.'], 200);
            } else {
                return response()->json(['error' => 'Registro no encontrado o no se pudo eliminar.'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
