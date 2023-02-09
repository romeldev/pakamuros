<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Exports\TriajeExport;
use App\Exports\ViewExport;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Resources\ReporteAtencionIngresoResource;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Emergencia\Http\Resources\ReporteServicioCamaResource;
use Modules\Emergencia\Http\Resources\ReporteTriajeResource;
use Modules\Emergencia\Models\Triaje;

class ReporteController extends Controller
{
    public function atencionIngresos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'desdeFecha' => 'required|date',
            'hastaFecha' => 'required|date',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $desdeFecha = Carbon::parse($request->desdeFecha);
        $hastaFecha = Carbon::parse($request->hastaFecha);

        $data = Atencion::query()
        ->where( DB::raw("(FechaIngreso + cast(HoraIngreso as time))"), '>=', $desdeFecha->format('d-m-Y H:i'))
        ->where( DB::raw("(FechaIngreso + cast(HoraIngreso as time))"), '<=', $hastaFecha->format('d-m-Y H:i'))
        ->with([
            'ServicioIngreso',
            'FuenteFinanciamiento',
            'FuenteFinanciamiento',
            'Paciente',
            'MovimientoHistoriaClinia',
        ])
        ->get()
        ;

        return ReporteAtencionIngresoResource::collection($data);
    }

    public function altasAtencion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'desdeFecha' => 'required|date',
            'hastaFecha' => 'required|date',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $desdeFecha = Carbon::parse($request->desdeFecha);
        $hastaFecha = Carbon::parse($request->hastaFecha);

        $data = Atencion::query()
            ->whereHas('cuenta', function($query){
                return $query->where('IdEstado', CuentaAtencion::ESTADO_ALTA_MEDICA)
                    ->orWhere('IdEstado', CuentaAtencion::ESTADO_ALTA_ADMIN);
            })
            ->where( DB::raw("(FechaIngreso + cast(HoraIngreso as time))"), '>=', $desdeFecha->format('d-m-Y H:i'))
            ->where( DB::raw("(FechaIngreso + cast(HoraIngreso as time))"), '<=', $hastaFecha->format('d-m-Y H:i'))
            ->get()
            ;

        return ReporteAtencionServicioIngreso::collection($data);
    }

    public function ocupacionCamas(Request $request)
    {
        $servicios = Servicio::where('IdTipoServicio', TipoServicio::CONSULTORIOS_EMERGENCIA)
        ->where('EsObservacionEmergencia', true)
        ->whereHas('Camas')
        ->with([
            'Camas.TipoCama',
            'Camas.EstadoCama',
            'Camas.CondicionOcupacion',
        ])
        ->get()
        ;

        if($request->format=='excel') {
            $fechaConsulta = now();
            $view = view('emergencia::reports.camas.ocupacion', compact('servicios', 'fechaConsulta'));
            // return $view;
            $viewExport = new ViewExport($view);
            return $viewExport->download('OCUPACION_CAMAS_' . $fechaConsulta->format('U') . '.xlsx');
        }else {
            return ReporteServicioCamaResource::collection($servicios);
        }

    }

    public function ingresos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'desdeFecha' => 'required|date',
            'hastaFecha' => 'required|date',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $desdeFecha = Carbon::parse($request->desdeFecha);
        $hastaFecha = Carbon::parse($request->hastaFecha);

        $triajes = Triaje::with([
            'Ingreso.Atencion.Paciente',
            'Ingreso.Usuario',
            'Ingreso.SisFiliacion',
            'Servicio',
            'Usuario',
            'TriajeDiagnosticos.Diagnostico',
            'TriajeDiagnosticos.SubclasificacionDx',
            'TriajeDiagnosticos.OrdenDx',
        ])
        ->where('FechaCreacion', '>=', $desdeFecha->format('d-m-Y H:i'))
        ->where('FechaCreacion', '<=', $hastaFecha->format('d-m-Y H:i'))
        ->orderBy('FechaCreacion')
        ->get();

        if($request->format=='pdf'){
            $view = view('emergencia::reports.ingresos', ['triajes' => $triajes]);
            // return $view;

            return Excel::download(new TriajeExport($view), 'triajes.xlsx');

        }else {
            return ReporteTriajeResource::collection($triajes);
        }
    }
}
