<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TipoComprobante;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TipoComprobanteRequest;
use Modules\Common\Http\Resources\TipoComprobanteResource;

class TipoComprobanteController extends Controller
{


    public function index(Request $request)
    {
        $data = TipoComprobante::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('id')
            ->paginate($request->itemsPerPage?? 10);

        return TipoComprobanteResource::collection($data);
    }


    public function store(TipoComprobanteRequest $request)
    {
        DB::beginTransaction();
        try {
            // Crea un nuevo modelo y guarda los datos
            $TipoComprobante = new TipoComprobante();
            $TipoComprobante->saveData($request->descripcion);

            DB::commit();
            return new TipoComprobanteResource($TipoComprobante);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], '500');
        }
    }


    public function update(Request $request, $id)
    {
        // Encuentra el registro por su ID
        $TipoComprobante = TipoComprobante::find($id);

        if (!$TipoComprobante) {
            return response()->json(['error' => 'Registro no encontrado.'], 404);
        }

        // Actualiza los campos con los datos del request
        $TipoComprobante->descripcion = $request->input('descripcion');

        // Guarda los cambios en la base de datos
        $TipoComprobante->save();

        // Retorna una respuesta exitosa
        return response()->json(['message' => 'Registro actualizado con éxito.', 'data' => $TipoComprobante], 200);
    }

    public function show(TipoComprobante $TipoComprobante)
    {
        return new TipoComprobanteResource($TipoComprobante);
    }


    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = TipoComprobante::where('id', $id)->delete();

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
