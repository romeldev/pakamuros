<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\CajaTurno;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CajaTurnoRequest;
use Modules\Common\Http\Resources\CajaTurnoResource;

class CajaTurnoController extends Controller
{


    public function index(Request $request)
    {
        $data = CajaTurno::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('id')
            ->paginate($request->itemsPerPage?? 10);

        return CajaTurnoResource::collection($data);
    }


    public function store(CajaTurnoRequest $request)
    {
        DB::beginTransaction();
        try {
            // Crea un nuevo modelo y guarda los datos
            $CajaTurno = new CajaTurno();
            $CajaTurno->saveData($request->descripcion);

            DB::commit();
            return new CajaTurnoResource($CajaTurno);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function update(Request $request, $id)
    {
        // Encuentra el registro por su ID
        $CajaTurno = CajaTurno::find($id);

        if (!$CajaTurno) {
            return response()->json(['error' => 'Registro no encontrado.'], 404);
        }

        // Actualiza los campos con los datos del request
        $CajaTurno->descripcion = $request->input('descripcion');

        // Guarda los cambios en la base de datos
        $CajaTurno->save();

        // Retorna una respuesta exitosa
        return response()->json(['message' => 'Registro actualizado con éxito.', 'data' => $CajaTurno], 200);
    }

    public function show(CajaTurno $cajaTurno)
    {
        return new CajaTurnoResource($cajaTurno);
    }


    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = CajaTurno::where('id', $id)->delete();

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
