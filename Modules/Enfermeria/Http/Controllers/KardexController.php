<?php

namespace Modules\Enfermeria\Http\Controllers;

use App\SIGH\Models\Common\RecetaFarm;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Enfermeria\Http\Requests\KardexMedicamentoRequest;
use Modules\Enfermeria\Http\Resources\KardexResource;
use Modules\Enfermeria\Http\Requests\KardexRequest;
use Modules\Enfermeria\Http\Resources\KardexShowResource;
use Modules\Enfermeria\Http\Resources\RecetaKardexResource;
use Modules\Enfermeria\Models\Kardex;

class KardexController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Kardex::where('IdAtencion', $request->IdAtencion)
            ->with(['Empleado', 'Estancia.Servicio'])
            ->orderBy('FechaApertura', 'desc')
            ->get();

        return KardexResource::collection($data);
    }

    public function store(KardexRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $kardex = (new Kardex())->saveData($request);
            DB::connection()->commit();
            return new KardexResource($kardex);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Kardex $kardex)
    {
        $kardex->load([
            'Servicio',
            'Empleado',
            'TipoEdad',
            'FuenteFinanciamiento',
            'TipoFinanciamiento',
            'Diagnosticos',
            'GradoDependencia',
            'GradoDependencia',
            'Seguimientos.SolucionAdministraciones.Turno',
            'Seguimientos.MedicamentoAdministraciones.Turno',
            'Seguimientos.SolicitudesEjecutadas.Estado',
            'Seguimientos.SolicitudesEjecutadas.Item',
            'Seguimientos.SolicitudesEjecutadas.PuntoCarga',
            'Seguimientos.InterconsultasEjecutadas.Turno',
            'Seguimientos.InterconsultasEjecutadas.Estado',
            'Seguimientos.InterconsultasEjecutadas.EspecialidadSolicitada',
            'Seguimientos.InterconsultasEjecutadas.ServicioSolicitado',
            'Seguimientos.IntervencionesEjecutadas.Turno',
            'Seguimientos.IntervencionesEjecutadas.Estado',
            'Soluciones',
            'Medicamentos',
        ]);
        return response()->json(KardexShowResource::make($kardex));
    }

    public function update(KardexRequest $request, Kardex $kardex)
    {
        // DB::connection()->beginTransaction();
        try {
            $kardex->saveData($request);
            // DB::connection()->commit();
            return new KardexShowResource($kardex);
        } catch (\Exception $e) {
            // DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateMedicamentos(KardexMedicamentoRequest $request, Kardex $kardex)
    {
        DB::connection()->beginTransaction();
        try {
            $records = $kardex->saveMedicamentos($request);
            DB::connection()->commit();
            $records->sortBy('Insumo.Nombre');
            return \Modules\Enfermeria\Http\Resources\KardexMedicamentoResource::collection($records);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Kardex $kardex)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $kardex->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function recetas(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
            'FechaInicio' => 'required|date',
            'FechaFin' => 'required|date',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $FechaInicio = Carbon::parse($request->FechaInicio);
        $FechaFin = Carbon::parse($request->FechaFin);


        $data = RecetaFarm::whereHas('Atencion', function($q) use($request) {
            return $q->where('IdAtencion', $request->IdAtencion);
        })
        ->with([
            'Detalles.Item',
            'Detalles.Via',
            'Detalles.Dosis',
            'Detalles.KardexRegistros',
            'Medico.Empleado',
        ])
        ->where('FechaReceta', '>=', $FechaInicio->format('d-m-Y H:i'))
        ->where('FechaReceta', '<=', $FechaFin->format('d-m-Y H:i'))
        ->orderBy('FechaReceta')
        ->get()
        ;

        return RecetaKardexResource::collection($data);
    }

    public function pdf(Kardex $kardex)
    {
        $kardex->load([
            'Servicio',
            'Empleado',
            'TipoEdad',
            'FuenteFinanciamiento',
            'TipoFinanciamiento',
            'Diagnosticos',
            'GradoDependencia',
            'GradoDependencia',
            'Seguimientos.SolucionAdministraciones.Turno',
            'Seguimientos.MedicamentoAdministraciones.Turno',
            'Seguimientos.SolicitudesEjecutadas.Estado',
            'Seguimientos.SolicitudesEjecutadas.Item',
            'Seguimientos.SolicitudesEjecutadas.PuntoCarga',
            'Seguimientos.InterconsultasEjecutadas.Turno',
            'Seguimientos.InterconsultasEjecutadas.Estado',
            'Seguimientos.InterconsultasEjecutadas.EspecialidadSolicitada',
            'Seguimientos.InterconsultasEjecutadas.ServicioSolicitado',
            'Seguimientos.IntervencionesEjecutadas.Turno',
            'Seguimientos.IntervencionesEjecutadas.Estado',
            'Seguimientos.IntervencionesEjecutadas.Servicio',
            'Soluciones.Insumos',
            'Medicamentos',
        ]);
        $html = view('enfermeria::reports.kardex.kardexPDF', compact('kardex'))->render();
        // dd($html);
        // return $html;
        // $pdf_config = ["margin_top" => 25, "margin_bottom" => 15];
        // $pdf = mpdfclass($pdf_config);
        // $pdf->loadHTML($html);
        // return $pdf->stream();
        $pdf = snappy([
            "title" => "KARDEX ENFERMERIA",
            "page-size" => "A4",
            "margin-top" => "7mm",
            "margin-bottom" => "0mm",
            "margin-right" => "5mm",
            "margin-left" => "5mm",
        ]);
        return $pdf->loadHTMLRaw($html)->stream();
        dd($kardex->toArray());
    }
}
