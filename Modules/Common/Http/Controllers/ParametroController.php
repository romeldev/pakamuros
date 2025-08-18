<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\ParametroRequest;
use Modules\Common\Http\Resources\ParametroResource;
use Modules\Common\Models\Parametro;
use App\SIGH\Models\Common\Auditoria;

class ParametroController extends Controller
{
    public function index(Request $request)
    {
        $data = Parametro::query()
            ->when($request->IdParametro, function($q, $value){
                $q->where("IdParametro", $value);
            })
            ->when($request->Codigo, function($q, $value){
                $q->where("Codigo", "like", "%{$value}%");
            })
            ->when($request->Grupo, function($q, $value){
                $q->where("Grupo", "like", "%{$value}%");
            })
            ->paginate($request->itemsPerPage?? 10);

        return ParametroResource::collection($data);
    }

    public function store(ParametroRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $parametro = (new Parametro())->saveData($request);
            // return new ParametroResource($parametro);
            if ($parametro->Codigo === 'AutorizaCatalogoServicio') {
                $a = Auditoria::Agregar(
                    auth()->id(),                   // ID usuario
                    Auditoria::AGREGAR,             // Acción (AGREGAR)
                    $parametro->IdParametro,       // ID registro afectado
                    $parametro->getTable(),        // Tabla (ej: "solicitudes")
                    deviceName(),                  // Dispositivo
                    $parametro->toArray()          // Datos completos
                );
            }
            DB::connection('sigh')->commit();
            return new ParametroResource($parametro);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ParametroRequest $request, Parametro $parametro)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $parametro->saveData($request);
            // return new ParametroResource($parametro);
            if ($parametro->Codigo === 'AutorizaCatalogoServicio') {
                $a = Auditoria::Agregar(
                    auth()->id(),                   // ID usuario
                    Auditoria::MODIFICAR,             // Acción (Modificar)
                    $parametro->IdParametro,       // ID registro afectado
                    $parametro->getTable(),        // Tabla (ej: "solicitudes")
                    deviceName(),                  // Dispositivo
                    $parametro->toArray()          // Datos completos
                );
            }
            DB::connection('sigh')->commit();
            return new ParametroResource($parametro);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Parametro $parametro)
    {
        return new ParametroResource($parametro);
    }

    public function destroy(Parametro $parametro)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $parametro->deleteData();
            // return response()->json(['deleted' => $deleted]);
            if ($parametro->Codigo == 'AutorizaCatalogoServicio') {
                $a = Auditoria::Agregar(
                    auth()->id(),                   // ID usuario
                    Auditoria::ELIMINAR,             // Acción (Modificar)
                    $parametro->IdParametro,       // ID registro afectado
                    $parametro->getTable(),        // Tabla (ej: "solicitudes")
                    deviceName(),                  // Dispositivo
                    $parametro->toArray()          // Datos completos
                );
            }
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
