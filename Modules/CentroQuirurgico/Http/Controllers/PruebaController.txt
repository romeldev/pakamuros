<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\Prueba;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\PruebaRequest;
use Modules\Common\Http\Resources\PruebaResource;

class PruebaController extends Controller
{
    public function index(Request $request)
    {
        $data = Prueba::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage ?? 10);

        return PruebaResource::collection($data);
    }

    public function store(PruebaRequest $request)
{
    DB::connection('sigh')->beginTransaction();

    try {
        // Crear el nuevo registro con FechaRegistro
        $prueba = new Prueba();
        $prueba->Descripcion = $request->Descripcion;
        $prueba->FechaRegistro = now(); // Asignar la fecha actual
        $prueba->save();

        DB::connection('sigh')->commit();
        return new PruebaResource($prueba);
    } catch (\Exception $e) {
        DB::connection('sigh')->rollBack();
        return response()->json($e->getMessage(), 500);
    }
}

    public function update(PruebaRequest $request, Prueba $prueba)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $prueba->saveData($request);
            DB::connection('sigh')->commit();
            return new PruebaResource($prueba);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Prueba $prueba)
    {
        return new PruebaResource($prueba);
    }

    public function destroy($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $prueba = Prueba::findOrFail($id);
            $prueba->delete();
            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Nuevos métodos para manejar la duplicación

    public function iniciarDuplicacion()
{
    DB::connection('sigh')->beginTransaction();

    try {
        // Obtener el último registro
        $ultimoRegistro = Prueba::latest('IdPrueba')->first();

        if ($ultimoRegistro) {
            // Actualizar la fecha de registro (opcional, si es necesario)
            $ultimoRegistro->FechaRegistro = now();
            $ultimoRegistro->save();
        }

        DB::connection('sigh')->commit();
        return response()->json(['message' => 'Duplicación iniciada']);
    } catch (\Exception $e) {
        DB::connection('sigh')->rollBack();
        return response()->json($e->getMessage(), 500);
    }
}

public function finalizarDuplicacion()
{
    DB::connection('sigh')->beginTransaction();

    try {
        // Obtener el último registro
        $ultimoRegistro = Prueba::latest('IdPrueba')->first();

        if ($ultimoRegistro) {
            // Detener la duplicación (opcional, si es necesario)
            $ultimoRegistro->FechaRegistro = now();
            $ultimoRegistro->save();
        }

        DB::connection('sigh')->commit();
        return response()->json(['message' => 'Duplicación detenida']);
    } catch (\Exception $e) {
        DB::connection('sigh')->rollBack();
        return response()->json($e->getMessage(), 500);
    }
}

    public function duplicarUltimoRegistro()
{
    DB::connection('sigh')->beginTransaction();

    try {
        // Obtener el último registro (el de IdPrueba más alto)
        $ultimoRegistro = Prueba::latest('IdPrueba')->first();

        if ($ultimoRegistro) {
            // Duplicar el registro
            $nuevoRegistro = $ultimoRegistro->replicate();
            $nuevoRegistro->FechaRegistro = now(); // Actualizar la fecha de registro
            $nuevoRegistro->save();
        }

        DB::connection('sigh')->commit();
        return response()->json($nuevoRegistro);
    } catch (\Exception $e) {
        DB::connection('sigh')->rollBack();
        return response()->json($e->getMessage(), 500);
    }
}
}