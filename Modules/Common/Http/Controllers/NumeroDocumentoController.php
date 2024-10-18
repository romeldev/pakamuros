<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

use Modules\Common\Http\Requests\NumeroDocumentoRequest;
use Modules\Common\Http\Resources\NumeroDocumentoResource;
use Modules\Common\Models\NumeroDocumento;

class NumeroDocumentoController extends Controller
{
    public function index(Request $request)
    {
        $data = NumeroDocumento::query()
            ->when($request->NroDocumento, function ($query, $value) {
                return $query->where('NroDocumento', 'like', "%$value%");
            })
            ->orderBy('IdCaja')
            ->paginate($request->itemsPerPage?? 10);

        return NumeroDocumentoResource::collection($data);
    }

    public function store(NumeroDocumentoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $nroDocumento = (new NumeroDocumento())->saveData($request);
            DB::connection('sigh')->commit();
            return new NumeroDocumentoResource($nroDocumento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(NumeroDocumentoRequest $request, $idCaja, $idTipoComprobante)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $nroDocumento = NumeroDocumento::where('IdCaja', $idCaja)
                                           ->where('IdTipoComprobante', $idTipoComprobante)
                                           ->firstOrFail();

            $nroDocumento->saveData($request);

            DB::connection('sigh')->commit();
            return new NumeroDocumentoResource($nroDocumento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json(['error' => 'Error al actualizar el registro: ' . $e->getMessage()], 500);
        }
    }




    public function show(NumeroDocumento $nroDocumento)
    {
        return new NumeroDocumentoResource($nroDocumento);
    }

    // public function destroy(NumeroDocumento $nroDocumento)
    // {
    //     DB::connection('sigh')->beginTransaction();
    //     try {
    //         $deleted = $nroDocumento->deleteData();
    //         // return response()->json(['deleted' => $deleted]);
    //         DB::connection('sigh')->commit();
    //         return response()->json(['deleted' => $deleted]);
    //     } catch (\Exception $e) {
    //         DB::connection('sigh')->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }
    public function destroy($IdCaja, $IdTipoComprobante)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Busca el documento utilizando IdCaja y IdTipoComprobante
            $nroDocumento = NumeroDocumento::where('IdCaja', $IdCaja)
                ->where('IdTipoComprobante', $IdTipoComprobante)
                ->firstOrFail(); // Lanza un 404 si no se encuentra

            $deleted = $nroDocumento->deleteData(); // Asegúrate de que este método esté definido en tu modelo

            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
