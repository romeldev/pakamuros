<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Http\Requests\TriajeRequest;
use Modules\ConsultaExterna\Http\Resources\TriajeAtencionResource;
use Modules\ConsultaExterna\Http\Resources\TriajePacienteResource;
use Modules\ConsultaExterna\Http\Resources\TriajeResource;
use Modules\ConsultaExterna\Models\Triaje;

class TriajeController extends Controller
{
    public function index(Request $request)
    {
        $query = AtencionCe::with([
            'paciente.sexo',
            'paciente.docIdentidad',
            'atencion.servicioIngreso',
            'atencion.tipoFinanciamiento',
        ]);

        if($request->IdCuenta) {
            $IdAtenciones = Atencion::where('IdCuentaAtencion', $request->IdCuenta)->select('IdAtencion')->pluck('IdAtencion');
            $query->whereIn('IdAtencion', $IdAtenciones);
        }

        if($request->ApellidosNombres) {
            $name = str_replace(' ', '', trim($request->ApellidosNombres));
            $NroHistorias = Paciente::whereRaw("RTRIM(CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre)) like '%$name%'")
                ->select('NroHistoriaClinica')->pluck('NroHistoriaClinica');
            $query->whereIn('NroHistoriaClinica', $NroHistorias);
        }

        if($request->NroDocumento) {
            $NroHistorias = Paciente::where('NroDocumento', $request->NroDocumento)->select('NroHistoriaClinica')->pluck('NroHistoriaClinica');
            $query->whereIn('NroHistoriaClinica', $NroHistorias);
        }

        $request->NroHistoria && $query->where('NroHistoriaClinica', $request->NroHistoria);

        $request->Fecha && $query->whereDate('TriajeFecha', $request->Fecha);

        $data = $query->latest('TriajeFecha')
            ->paginate($request->itemsPerPage);

        return TriajeResource::collection($data);
    }

    public function store(TriajeRequest $request)
    {
        DB::beginTransaction();
        try {
            $atencionCe = new AtencionCe();
            $atencionCe->saveTriaje($request);
            // return new TriajeResource($triaje);
            DB::commit();
            return new TriajeResource($atencionCe);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TriajeRequest $request, $id)
    {
        $atencionCe = AtencionCe::find($id);

        DB::beginTransaction();
        try {
            $atencionCe->saveTriaje($request);
            return new TriajeResource($atencionCe);
            DB::commit();
            return new TriajeResource($atencionCe);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Triaje $triaje)
    {
        return new TriajeResource($triaje);
    }

    public function destroy(Triaje $triaje)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $triaje->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscarAtencion(Request $request)
    {
        $atencion = Atencion::firstWhere('IdCuentaAtencion', $request->IdCuenta);

        $triaje = $atencion? AtencionCe::find($atencion->IdAtencion): null;

        $paciente = $atencion? $atencion->paciente: null;

        return response()->json( [
            'atencion' => $atencion? new TriajeAtencionResource($atencion): null,
            'paciente' => $paciente? new TriajePacienteResource($paciente): null,
            'triaje' => $triaje,
        ]);
    }
}
