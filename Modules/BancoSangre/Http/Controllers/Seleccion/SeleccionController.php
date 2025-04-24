<?php

namespace Modules\BancoSangre\Http\Controllers\Seleccion;

use App\Exports\BancoSangreSeleccionDonanteExport;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Requests\SolicitudReq;
use Modules\BancoSangre\Http\Resources\Seleccion\BSSolicitudListResource;
use Modules\BancoSangre\Models\Solicitud;
use Modules\BancoSangre\Http\Resources\Seleccion\SolicitudShowResource;

class SeleccionController extends Controller
{
    public function filter()
    {
        $meta = array();
        $filter = "idTipoLocales='F' and idEstado=1";
        $meta["almacenes"] = DB::connection("sqlsrv_sigh")->select("exec FarmAlmacenFiltrar ?", [$filter]);
        return $meta;
    }

    public function index(Request $request)
    {
        $records = $this->getRecords($request);
        return BSSolicitudListResource::collection($records->paginate($request->per_page ?? 10));
    }

    public function store(SolicitudReq $request){
        DB::beginTransaction();
        try {
            $solicitud = Solicitud::find($request->id) ?? new Solicitud();
            $solicitud->storeOrUpdate($request->all());
            auditStore($solicitud, 'REGISTRO');
            DB::commit();
            event(new SolicitudDonacionEvent($solicitud, 'solicitud'));
            return response()->json(SolicitudShowResource::make($solicitud));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function update(SolicitudReq $request, Solicitud $solicitud)
    {
        $solicitud->storeOrUpdate($request->all());
        auditStore($solicitud, 'ACTUALIZO');
        event(new SolicitudDonacionEvent($solicitud, 'solicitud','actualizo'));
        return response()->json(SolicitudShowResource::make($solicitud));
    }

    public function show(Solicitud $solicitud)
    {
        return response()->json(SolicitudShowResource::make($solicitud));
    }

    public function destroy(Solicitud $solicitud)
    {
        DB::beginTransaction();
        try {
            auditStore($solicitud, 'ELIMINO');
            $solicitud->examenPreDonacion()->delete();
            $solicitud->examenFisico()->delete();
            $solicitud->respuestasExaminador->each(function ($respuesta) {
                $respuesta->respuestasRePregunta()->delete();
            });
            $solicitud->respuestasExaminador()->delete();
            $solicitud->respuestasEntrevistador->each(function ($respuesta) {
                $respuesta->respuestasRePregunta()->delete();
            });
            $solicitud->respuestasEntrevistador()->delete();
            $solicitud->precalificacionDetalle()->delete();
            $solicitud->delete();
            DB::commit();
            event(new SolicitudDonacionEvent($solicitud, 'solicitud','elimino'));
            return response()->json('Ok');
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function print(Solicitud $solicitud)
    {
        $pdf = mpdfclass(["margin_top" => 25, "margin_bottom" => 15, "format" => "A4", "title" => "SOLICITUD DEL DONANTE"]);
        if ($solicitud->diferido) {
            $watermark = make_watermark('DIFERIDO', false, 3);
            $pdf->getMpdf()->SetWatermarkImage($watermark, 0.12, 'P', 'P');
        }
        $departamento = 'DEPARTAMENTO DE APOYO AL TRATAMIENTO';
        $servicio = 'SERVICIO DE HEMOTERAPIA Y BANCO DE SANGRE';
        $pdf->loadHeaderView('pdf.common.header_landscape_v2', compact('departamento', 'servicio'));
        $pdf->loadFooterView('pdf.common.footer_landscape');
        $pdf->loadView('bancosangre::pdf.donacion.seleccion_donante', compact('solicitud'));
        auditStore($solicitud, 'IMPRIMIO');
        return $pdf->stream();
    }

    private function getRecords($request)
    {   
        $model = $request->TipoBusqueda == 'Paciente' ? 'paciente' : 'postulante';

        $query = Solicitud::with(['estadoExamenFisico', 'preCalificacion', $model])
                ->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function ($query) use ($request, $model) {
                    $query->whereHas($model, function ($query) use ($request) {
                        $query->where('NroDocumento', $request->BuscarTexto);
                    });
                })
                /*->when($request->BuscarPor == 'NroHistoriaClinica' && $request->BuscarTexto, function ($query) use ($request) {
                    $query->whereHas('postulante', function ($query) use ($request) {
                        $query->where('NroHistoriaClinica', $request->BuscarTexto);
                    });
                })*/
                ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($query) use ($request, $model) {
                    $query->whereHas($model, function ($query) use ($request, $model) {
                        $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                        if($model == 'paciente')
                            $query->whereRaw("CONCAT(postulante.ApellidoPaterno, postulante.ApellidoMaterno, postulante.Nombre) like '%$ApellidosNombres%'");
                        else
                        $query->whereRaw("CONCAT(paciente.ApellidoPaterno, paciente.ApellidoMaterno, paciente.PrimerNombre) like '%$ApellidosNombres%'");
                    });
                })
                ->when($request->fechaInicio, function($query, $value){
                    $query->whereDate('fechaSolicitud','>=', $value);
                })
                ->when($request->fechaFin, function($query, $value){
                    $query->whereDate('fechaSolicitud', '<=', $value);
                })
                ->orderBy("fechaSolicitud", "DESC")
                ->orderBy("horaSolicitud", "DESC");
        return $query;
    }

    public function exportExcel(Request $request){

        $records = $this->getRecords($request)->get();
        $view =  view('bancosangre::reports.reportSeleccionDonanteExcel', ['Solicitudes' => $records, 
                                                                        'FechaInicio'=> $request->fechaInicio, 
                                                                        'FechaFin'=> $request->fechaFin]);
        return Excel::download(new BancoSangreSeleccionDonanteExport ($view), 'SeleccionDonantes.xlsx');

    }
}
