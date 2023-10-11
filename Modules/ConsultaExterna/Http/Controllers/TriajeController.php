<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use App\SIGH\Models\ConsultaExterna\TriajeCe as Triaje;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Http\Requests\TriajeBuscarCuentaRequest;
use Modules\ConsultaExterna\Http\Requests\TriajeRequest;
use Modules\ConsultaExterna\Http\Resources\TriajeAtencionResource;
use Modules\ConsultaExterna\Http\Resources\TriajePacienteResource;
use Modules\ConsultaExterna\Http\Resources\TriajeResource;
use Modules\ConsultaExterna\Http\Resources\TriajeShowResource;

class TriajeController extends Controller
{
    public function index(Request $request)
    {
        $query = Triaje::with([
            'paciente',
            'atencion.servicioIngreso',
        ])
        ->whereNotNull('TriajeFecha')
        ->whereHas('atencion', function($query) use($request) {
            return $query
                ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query) use($request) {
                    return $query->where('IdCuentaAtencion', $request->BuscarTexto);
                })
                ->when($request->BuscarPor=='NroHistoria' && $request->BuscarTexto, function($query) use($request) {
                    return $query->whereHas('Paciente', function($query) use($request) {
                        return $query->where('NroHistoriaClinica', $request->BuscarTexto);
                    });
                })
                ->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($query) use($request) {
                    return $query->whereHas('Paciente', function($query) use($request) {
                        return $query->where('NroDocumento', $request->BuscarTexto);
                    });
                })
                ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($query) use($request) {
                    return $query->whereHas('Paciente', function($query) use($request) {
                        $name = str_replace(' ', '', trim($request->BuscarTexto));
                        return $query->whereRaw("RTRIM(CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre)) like '%$name%'");
                    });
                })
            ;
        })
        ->when($request->NroHistoria, function($query) use($request) {
            return $query->where('NroHistoriaClinica', $request->NroHistoria);
        })
        ->when($request->Fecha, function($query) use($request) {
            return $query->whereDate('TriajeFecha', $request->Fecha);
        })
        ;

        $data = $query->latest('TriajeFecha')
            ->paginate($request->itemsPerPage);

        return TriajeResource::collection($data);
    }

    public function store(TriajeRequest $request)
    {
        DB::connection('sigh_ext')->beginTransaction();
        try {
            $triaje = Triaje::firstWhere('idAtencion', $request->IdAtencion)?? new Triaje(['idAtencion' => $request->IdAtencion ]);
            $triaje->saveData($request);
            auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::AGREGAR, "IdAtencion: $triaje->idAtencion");
            // return new TriajeResource($triaje);
            DB::connection('sigh_ext')->commit();
            return new TriajeResource($triaje);
        } catch (\Exception $e) {
            DB::connection('sigh_ext')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TriajeRequest $request, Triaje $triaje)
    {
        DB::connection('sigh_ext')->beginTransaction();
        try {
            $triaje->saveData($request);
            auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::MODIFICAR, "IdAtencion: $triaje->idAtencion");
            // return new TriajeResource($triaje);
            DB::connection('sigh_ext')->commit();
            return new TriajeResource($triaje);
        } catch (\Exception $e) {
            DB::connection('sigh_ext')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Triaje $triaje)
    {
        return new TriajeShowResource($triaje);
    }

    public function destroy(Triaje $triaje)
    {
        DB::connection('sigh_ext')->beginTransaction();
        try {
            $deleted = $triaje->deleteData();
            auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::ELIMINAR, "IdAtencion: $triaje->idAtencion");
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh_ext')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh_ext')->rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscarAtencionCuenta(TriajeBuscarCuentaRequest $request)
    {
        $atencion = Atencion::firstWhere('IdCuentaAtencion', $request->IdCuenta);

        $triaje = ($atencion && $atencion->atencionCe->NroHistoriaClinica)? $atencion->atencionCe: null;

        $paciente = $atencion? $atencion->paciente: null;

        return response()->json( [
            'atencion' => $atencion? new TriajeAtencionResource($atencion): null,
            'paciente' => $paciente? new TriajePacienteResource($paciente): null,
            'triaje' => $triaje,
        ]);
    }

    public function buscarAtencionPaciente(Paciente $paciente)
    {
        $atencion = $paciente->atenciones()
        ->where('IdTipoServicio', TipoServicio::CONSULTORIOS_EXTERNA)
        ->latest('IdAtencion')
        ->first();

        $triaje = ($atencion && $atencion->atencionCe->NroHistoriaClinica)? $atencion->atencionCe: null;

        $paciente = $atencion? $atencion->paciente: null;

        return response()->json( [
            'atencion' => $atencion? new TriajeAtencionResource($atencion): null,
            'paciente' => $paciente? new TriajePacienteResource($paciente): null,
            'triaje' => $triaje,
        ]);
    }
}
