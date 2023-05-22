<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\PreAdmisionRequest;
use Modules\Emergencia\Http\Resources\PreAdmisionResource;
use Modules\Emergencia\Models\Triaje;

class PreAdmisionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'IdTipoServicio' => 'required'
        ]);

        $itemsPerPage = $request->itemsPerPage?? -1;

        $query = Triaje::with([
            'ServicioTriaje',
            'OrigenAtencion',
            'DocIdentidad',
            'FiliacionSis',
        ])->where('IdTipoServicio', $request->IdTipoServicio);

        $request->IdTriaje && $query->where('IdTriaje', $request->IdTriaje);
        // $request->Fecha && $query->whereDate('created_at', '=', Carbon::parse($request->Fecha)->format('d-m-Y'));
        $request->Fecha && $query->whereDate('created_at', '=', $request->Fecha);
        $request->NroDocumento && $query->where('NroDocumento', $request->NroDocumento);
        $request->ApellidosNombres && $query->whereRaw("REPLACE( CONCAT(ApellidoPaterno, ApellidoMaterno, Nombres), ' ', '') LIKE '%$request->ApellidosNombres%'");

        $data = $query->orderBy('created_at', 'desc')->paginate($itemsPerPage);

        return PreAdmisionResource::collection($data);
    }

    public function store(PreAdmisionRequest $request)
    {
        DB::beginTransaction();
        try {
            $item = new Triaje();
            $item->savePreAdmision($request);
            // return new PreAdmisionResource($item);
            DB::commit();
            return new PreAdmisionResource($item);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(PreAdmisionRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $item = Triaje::find($id);
            $item->savePreAdmision($request);
            // return new PreAdmisionResource($item);
            DB::commit();
            return new PreAdmisionResource($item);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show($id)
    {
        $item = Triaje::find($id);
        return new PreAdmisionResource($item);
    }

    public function destroy($id)
    {
        DB::connection()->beginTransaction();
        try {
            $triaje = Triaje::find($id);
            $deleted = $triaje->deletePreAdmision();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
