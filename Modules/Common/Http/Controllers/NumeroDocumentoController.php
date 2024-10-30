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
            // return new NumeroDocumentoResource($nroDocumento);
            DB::connection('sigh')->commit();
            return new NumeroDocumentoResource($nroDocumento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(NumeroDocumentoRequest $request, NumeroDocumento $nroDocumento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $nroDocumento->saveData($request);
            // return new NumeroDocumentoResource($nroDocumento);
            DB::connection('sigh')->commit();
            return new NumeroDocumentoResource($nroDocumento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(NumeroDocumento $nroDocumento)
    {
        return new NumeroDocumentoResource($nroDocumento);
    }

    public function destroy(NumeroDocumento $nroDocumento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $nroDocumento->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
