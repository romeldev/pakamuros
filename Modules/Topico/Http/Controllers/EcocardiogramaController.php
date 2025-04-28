<?php

namespace Modules\Topico\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\AnatoPatologia\Http\Resources\SolicitudesResource;
use Modules\Topico\Models\Ecocardiograma;
use Modules\AnatoPatologia\Models\Solicitudes;

class EcocardiogramaController extends Controller
{
    public function index(Request $request)
    {
        $data = Solicitudes::query()
            // ->where('Estado', 0)
            // ->when($request->IdEcocardiograma, function ($query) use ($request) {
            //     return $query->where('IdEcocardiograma', $request->IdEcocardiograma);
            // })
            // ->when(!$request->IdEcocardiograma && $request->IdAtencion, function ($query) use ($request) {
            //     return $query->where('IdAtencion', $request->IdAtencion);
            // })
            ->orderBy('Estado', 'asc')
            ->paginate($request->itemsPerPage ?? 10);

        return SolicitudesResource::collection($data);
    }


    public function store(SolicitudesRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Crear la solicitud
            $solicitud = new Solicitudes();
            $solicitud->IdAtencion = $request->IdAtencion;
            
            $solicitud->save();

            $a = Auditoria::Agregar(
                auth()->id(),                   // ID usuario
                Auditoria::AGREGAR,             // Acción (AGREGAR)
                $solicitud->IdSolicitud,       // ID registro afectado
                $solicitud->getTable(),        // Tabla (ej: "solicitudes")
                deviceName(),                  // Dispositivo
                $solicitud->toArray()          // Datos completos
            );

            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Solicitud creada con éxito'], 201);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json(['error' => 'Error al crear la solicitud', 'message' => $e->getMessage()], 500);
        }
    }


    public function update(SolicitudesRequest $request, Solicitudes $solicitude)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Actualizar solo los campos permitidos
            $solicitude->IdAtencion = $request->IdAtencion;
            $solicitude->save();

            $a = Auditoria::Agregar(
                auth()->id(),                   // ID usuario
                Auditoria::MODIFICAR,             // Acción (Modificar)
                $solicitude->IdSolicitud,       // ID registro afectado
                $solicitude->getTable(),        // Tabla (ej: "solicitudes")
                deviceName(),                  // Dispositivo
                $solicitude->toArray()          // Datos completos
            );


            DB::connection('sigh')->commit();

            // Devolver la respuesta con el objeto actualizado
            return response()->json([
                'message' => 'Solicitud actualizada con éxito',
                'data' => new SolicitudesResource($solicitude), // Usar el recurso para transformar el objeto
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json(['error' => 'Error al actualizar la solicitud', 'message' => $e->getMessage()], 500);
        }
    }


    public function show(Solicitudes $solicitude)
    {
        return new SolicitudesResource($solicitude);
    }

    public function destroy(Solicitudes $solicitude)
    {
        DB::connection('sigh')->beginTransaction();
        try {

            // Eliminar la solicitud
            $solicitude->delete();
            $a = Auditoria::Agregar(
                auth()->id(),                   // ID usuario
                Auditoria::ELIMINAR,             // Acción (Modificar)
                $solicitude->IdSolicitud,       // ID registro afectado
                $solicitude->getTable(),        // Tabla (ej: "solicitudes")
                deviceName(),                  // Dispositivo
                $solicitude->toArray()          // Datos completos
            );
            DB::connection('sigh')->commit();

            // Devolver una respuesta de éxito
            return response()->json([
                'message' => 'Solicitud eliminada con éxito',
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'error' => 'Error al eliminar la solicitud',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

}
