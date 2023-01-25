<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
<<<<<<< HEAD
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
=======
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use App\SIGH\Models\ConsultaExterna\TriajeCe as Triaje;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Http\Requests\TriajeBuscarCuentaRequest;
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
use Modules\ConsultaExterna\Http\Requests\TriajeRequest;
use Modules\ConsultaExterna\Http\Resources\TriajeAtencionResource;
use Modules\ConsultaExterna\Http\Resources\TriajePacienteResource;
use Modules\ConsultaExterna\Http\Resources\TriajeResource;
<<<<<<< HEAD
use Modules\ConsultaExterna\Models\Triaje;
=======
use Modules\ConsultaExterna\Http\Resources\TriajeShowResource;
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf

class TriajeController extends Controller
{
    public function index(Request $request)
    {
<<<<<<< HEAD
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
=======
        $query = Triaje::with([
            'paciente',
            'atencion.servicioIngreso',
        ])
        ->whereHas('atencion', function($query) use($request) {
            return $query
                ->when($request->IdCuenta, function($query) use($request) {
                    return $query->where('IdCuentaAtencion', $request->IdCuenta);
                })
                ->when($request->NroDocumento, function($query) use($request) {
                    return $query->whereHas('paciente', function($query) use($request) {
                        return $query->where('NroDocumento', $request->NroDocumento);
                    });
                })
                ->when($request->ApellidosNombres, function($query) use($request) {
                    return $query->whereHas('paciente', function($query) use($request) {
                        $name = str_replace(' ', '', trim($request->ApellidosNombres));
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

        // if($request->IdCuenta) {
        //     $IdAtenciones = Atencion::where('IdCuentaAtencion', $request->IdCuenta)
        //         ->where('IdTipoServicio', TipoServicio::CONSULTORIOS_EXTERNA)
        //         ->select('IdAtencion')->pluck('IdAtencion');
        //     $query->whereIn('IdAtencion', $IdAtenciones);
        // }

        // if($request->ApellidosNombres) {
        //     $name = str_replace(' ', '', trim($request->ApellidosNombres));
        //     $NroHistorias = Paciente::whereRaw("RTRIM(CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre)) like '%$name%'")
        //         ->select('NroHistoriaClinica')->pluck('NroHistoriaClinica');
        //     $query->whereIn('NroHistoriaClinica', $NroHistorias);
        // }

        // if($request->NroDocumento) {
        //     $NroHistorias = Paciente::where('NroDocumento', $request->NroDocumento)->select('NroHistoriaClinica')->pluck('NroHistoriaClinica');
        //     $query->whereIn('NroHistoriaClinica', $NroHistorias);
        // }

        // $request->NroHistoria && $query->where('NroHistoriaClinica', $request->NroHistoria);

        // $request->Fecha && $query->whereDate('TriajeFecha', $request->Fecha);
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf

        $data = $query->latest('TriajeFecha')
            ->paginate($request->itemsPerPage);

        return TriajeResource::collection($data);
    }

    public function store(TriajeRequest $request)
    {
        DB::beginTransaction();
        try {
<<<<<<< HEAD
            $atencionCe = new AtencionCe();
            $atencionCe->saveTriaje($request);
            // return new TriajeResource($triaje);
            DB::commit();
            return new TriajeResource($atencionCe);
=======
            $triaje = new Triaje();
            $triaje->saveData($request);
            auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::AGREGAR, "IdAtencion: $triaje->idAtencion");
            DB::commit();
            return new TriajeResource($triaje);
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

<<<<<<< HEAD
    public function update(TriajeRequest $request, $id)
    {
        $atencionCe = AtencionCe::find($id);

        DB::beginTransaction();
        try {
            $atencionCe->saveTriaje($request);
            return new TriajeResource($atencionCe);
            DB::commit();
            return new TriajeResource($atencionCe);
=======
    public function update(TriajeRequest $request, Triaje $triaje)
    {
        DB::beginTransaction();
        try {
            $triaje->saveData($request);
            auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::MODIFICAR, "IdAtencion: $triaje->idAtencion");
            // return new TriajeResource($triaje);
            DB::commit();
            return new TriajeResource($triaje);
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Triaje $triaje)
    {
<<<<<<< HEAD
        return new TriajeResource($triaje);
=======
        return new TriajeShowResource($triaje);
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
    }

    public function destroy(Triaje $triaje)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $triaje->deleteData();
<<<<<<< HEAD
=======
            auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::ELIMINAR, "IdAtencion: $triaje->idAtencion");
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

<<<<<<< HEAD
    public function buscarAtencion(Request $request)
    {
        $atencion = Atencion::firstWhere('IdCuentaAtencion', $request->IdCuenta);

        $triaje = $atencion? AtencionCe::find($atencion->IdAtencion): null;
=======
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
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf

        $paciente = $atencion? $atencion->paciente: null;

        return response()->json( [
            'atencion' => $atencion? new TriajeAtencionResource($atencion): null,
            'paciente' => $paciente? new TriajePacienteResource($paciente): null,
            'triaje' => $triaje,
        ]);
    }
}
