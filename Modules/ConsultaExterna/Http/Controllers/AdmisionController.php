<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Jobs\CitaAsignadaJob;
use Modules\ConsultaExterna\Http\Requests\AdmisionDestroyRequest;
use Modules\ConsultaExterna\Http\Resources\AdmisionResource;
use Modules\ConsultaExterna\Http\Requests\AdmisionRequest;
use Modules\ConsultaExterna\Http\Resources\AdmisionHistorialResource;
use Modules\ConsultaExterna\Models\Admision;

class AdmisionController extends Controller
{
    public function store(AdmisionRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $admision = (new Admision())->saveAdmision($request);

            $cita = $admision->Cita->load('Atencion');
            CitaAsignadaJob::dispatch($cita->IdCita);
            $a = Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $cita->IdCita, $cita->getTable(), deviceName(), $cita->toArray() );

            // return new AdmisionResource($admision);
            DB::connection('sigh')->commit();
            return new AdmisionResource($admision);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Admision $admision)
    {
        return new AdmisionResource($admision);
    }

    public function update(AdmisionRequest $request, Admision $admision)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $admision->saveAdmision($request);
            // return new AdmisionResource($admision);
            DB::connection('sigh')->commit();
            return new AdmisionResource($admision);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(AdmisionDestroyRequest $request, Admision $admision)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cita = $admision->Cita->load('Atencion');
            $data['success'] = $admision->deleteAdmision($request);

            $a = Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $cita->IdCita, $cita->getTable(), deviceName(), $cita->toArray() );

            // return response(['data' => $data]);
            DB::connection('sigh')->commit();
            return response(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function pacienteHistorial(Paciente $paciente)
    {
        $data = Admision::where('IdPaciente', $paciente->IdPaciente)
            ->with('ServicioIngreso')
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('FechaEgreso', 'desc')
            ->get();

        return AdmisionHistorialResource::collection($data);
    }

}
