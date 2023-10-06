<?php

namespace Modules\BancoSangre\Http\Controllers;

use App\Helpers\PeriodoHelper;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Models\Archivero;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Requests\SolicitudReq;
use Modules\BancoSangre\Http\Resources\BSSolicitudListResource;
use Modules\BancoSangre\Models\Postulante;
use Modules\BancoSangre\Models\Solicitud;
use Modules\BancoSangre\Http\Resources\BSSolicitudResource;
use Modules\BancoSangre\Models\Viaje;

class SolicitudDonacionController extends Controller
{
    public function filter()
    {
        $meta = array();
        $filter = "idTipoLocales='F' and idEstado=1";
        $meta["almacenes"] = DB::connection("sqlsrv_sigh")->select("exec FarmAlmacenFiltrar ?", [$filter]);
        return $meta;
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? 10;
        $periodo = (new PeriodoHelper($request->all()))->getPeriod('Y-m-d');
        $records = $this->getRecords($request->almacen_id, $periodo);
        return BSSolicitudListResource::collection($records->paginate($per_page));
    }

    private function getRecords($almacen_id, $periodo)
    {
        $d_start     = $periodo->start;
        $d_end       = $periodo->end;
        $query = Solicitud::with(['estadoExamenFisico','preCalificacion'])
            ->orderBy("fechaSolicitud", "DESC")
            ->orderBy("horaSolicitud", "DESC");
        $query = $query->whereBetween('fechaSolicitud', [$d_start, $d_end]);
        return $query;
    }
    public function store(SolicitudReq $request)
    {
        $filtered = $request->except(['estadoexamenfisico_id', 'obser_examenFisico', 'numGestaciones', 'id', 'precalificacion_id']);
        DB::beginTransaction();
        try {
            $postulante = Postulante::createOrGet($request->postulante);
            if (needle($request->postulante)->isUpdated) {
                $postulante->updatePaciente($request->postulante);
            }
            $filtered['codigoPostulante'] = Solicitud::generateCodigoPost();
            $solicitud = new Solicitud((array)$filtered);
            $viajes = collect($request->viajes);
            $viajes = $viajes->where('id', '=', null);
            $viajes = $viajes->map(function ($viaje) {
                return new Viaje($viaje);
            });
            $postulante->solicitudes()->save($solicitud);
            $postulante->viajes()->saveMany($viajes);

            auditStore($solicitud, 'Registrar', $solicitud->id, null, false);
            db::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 501);
        }
        event(new SolicitudDonacionEvent($solicitud, 'registro'));
        return response()->json(new BSSolicitudResource($solicitud));
    }
    public function edit(SolicitudReq $request, Solicitud $solicitud)
    {
        // dd($request->all());
        throw new \Exception("No se puede editar los datos de una solicitud registrada");
        DB::beginTransaction();
        try {
            $postulante = Postulante::createOrGet($request->postulante);
            if (needle($request->postulante)->isUpdated) {
                $postulante->updatePaciente($request->postulante);
            }
            // $solicitud->edad_postulante_anos = $postulante->paciente->edad->Edad;
            $viajes = collect($request->viajes);
            $viajes = $viajes->where('id', '=', null);
            $viajes = $viajes->map(function ($viaje) {
                return new Viaje($viaje);
            });
            $solicitud->id_pacienteGalenhos = $request->id_pacienteGalenhos;
            $solicitud->save();
            //$postulante->solicitudes()->save($solicitud);
            //$postulante->viajes()->saveMany($viajes);
            auditStore($solicitud, 'Editar', $solicitud->id, null, false);
            db::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 501);
        }
        event(new SolicitudDonacionEvent($solicitud, 'registro','actualizo'));
        return response()->json(new BSSolicitudResource($solicitud));
    }

    public function print(Solicitud $solicitud)
    {
        $pdf = mpdfclass(["margin_top" => 25, "margin_bottom" => 15, "format" => "A4", "title" => "SOLICITUD DEL DONANTE"]);
        $departamento = 'DEPARTAMENTO DE APOYO AL TRATAMIENTO';
        $servicio = 'SERVICIO DE HEMOTERAPIA Y BANCO DE SANGRE';
        $pdf->loadHeaderView('pdf.common.header_landscape_v2', compact('departamento', 'servicio'));
        $pdf->loadFooterView('pdf.common.footer_landscape');
        $pdf->loadView('bancosangre::pdf.donacion.seleccion_donante', compact('solicitud'));
        //$pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . '' . '|Página {PAGENO} de {nbpg}');
        return $pdf->stream();
    }

    public function show(Solicitud $solicitud)
    {
        return response()->json(new BSSolicitudResource($solicitud));
    }

    public function destroy(Solicitud $solicitud)
    {
        //delete relations
        DB::beginTransaction();
        try {
            $solicitud->examenPreDonacion()->delete();
            $solicitud->examenFisico()->delete();
            $solicitud->respuestasExaminador()->delete();
            $solicitud->respuestasEntrevistador()->delete();
            $solicitud->delete();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 501);
        }
        auditStore($solicitud, 'Elimino', $solicitud->id, null, false);
        event(new SolicitudDonacionEvent($solicitud, 'registro','elimino'));
        return response()->json('Ok');
    }
}
