<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\EstadoComprobante;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\EstadoComprobanteRequest;
use Modules\Common\Http\Resources\EstadoComprobanteResource;

class EstadoComprobanteController extends Controller
{
    public function index(Request $request)
    {
        $data = EstadoComprobante::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return EstadoComprobanteResource::collection($data);
    }


    public function store(EstadoComprobanteRequest $request)
    {
        DB::beginTransaction();
        try {
            // Crea un nuevo modelo y guarda los datos
            $EstadoComprobante = new EstadoComprobante();
            $EstadoComprobante->saveData($request->descripcion);

            DB::commit();
            return new EstadoComprobanteResource($EstadoComprobante);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function update(Request $request, $idEstado)
    {
        // Encuentra el registro por su ID
        $EstadoComprobante = EstadoComprobante::find($idEstado);

        if (!$EstadoComprobante) {
            return response()->json(['error' => 'Registro no encontrado.'], 404);
        }

        // Actualiza los campos con los datos del request
        $EstadoComprobante->descripcion = $request->input('descripcion');

        // Guarda los cambios en la base de datos
        $EstadoComprobante->save();

        // Retorna una respuesta exitosa
        return response()->json(['message' => 'Registro actualizado con éxito.', 'data' => $EstadoComprobante], 200);
    }


    public function show(EstadoComprobante $estadoComprobante)
    {
        return new EstadoComprobanteResource($estadoComprobante);
    }


    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = EstadoComprobante::where('id', $id)->delete();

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
