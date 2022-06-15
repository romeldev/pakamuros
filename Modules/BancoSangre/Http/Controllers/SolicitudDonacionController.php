<?php

namespace Modules\BancoSangre\Http\Controllers;

use App\Helpers\PeriodoHelper;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Http\Requests\SolicitudReq;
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
        return BSSolicitudResource::collection($records->paginate($per_page));
    }

    private function getRecords($almacen_id, $periodo)
    {
        $d_start     = $periodo->start;
        $d_end       = $periodo->end;
        $query = Solicitud::orderBy("fechaSolicitud", "DESC")->orderBy("horaSolicitud", "DESC");
        $query = $query->whereBetween('fechaSolicitud', [$d_start, $d_end]);
        return $query;
    }
    public function store(SolicitudReq $request)
    {
        $filtered = $request->except(['estadoexamenfisico_id', 'obser_examenFisico', 'numGestaciones', 'id', 'precalificacion_id']);
        DB::beginTransaction();
        try {
            $postulante = Postulante::createOrGet((object)$request->postulante);
            if (needle($request->postulante)->isUpdated) {
                $postulante->updatePaciente((object)$request->postulante);
            }
            $filtered['codigoPostulante'] = Solicitud::generateCodigoPost();
            $solicitud = new Solicitud($filtered);
            $solicitud->edad_postulante_anos = $postulante->paciente->edad->Edad;
            $viajes = collect($request->viajes);
            $viajes = $viajes->where('id', '=', null);
            $viajes = $viajes->map(function ($viaje) {
                return new Viaje($viaje);
            });
            //$solicitud->
            $postulante->solicitudes()->save($solicitud);
            $postulante->viajes()->saveMany($viajes);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 501);
        }
        db::commit();
        return response()->json(new BSSolicitudResource($solicitud));
    }
    public function edit(SolicitudReq $request, Solicitud $solicitud)
    {
        throw new \Exception("No se puede editar los datos de una solicitud registrada");
        DB::beginTransaction();
        try {
            $postulante = Postulante::createOrGet((object)$request->postulante);
            if (needle($request->postulante)->isUpdated) {
                $postulante->updatePaciente((object)$request->postulante);
            }
            $filtered['codigoPostulante'] = Solicitud::generateCodigoPost();
            $solicitud = new Solicitud($filtered);
            $solicitud->edad_postulante_anos = $postulante->paciente->edad->Edad;
            $viajes = collect($request->viajes);
            $viajes = $viajes->where('id', '=', null);
            $viajes = $viajes->map(function ($viaje) {
                return new Viaje($viaje);
            });
            //$solicitud->
            $postulante->solicitudes()->save($solicitud);
            $postulante->viajes()->saveMany($viajes);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 501);
        }
        db::commit();
        return response()->json(new BSSolicitudResource($solicitud));
    }

    public function print(Solicitud $solicitud)
    {
        $pdf = mpdfclass(["margin_top" => 25,"margin_bottom"=> 15, "format" => "A4", "title" => "SOLICITUD DEL DONANTE"]);
        $pdf->loadHeaderView('pdf.common.header_landscape_v2');
        $pdf->loadFooterView('pdf.common.footer_landscape');
        $pdf->loadView('bancosangre::pdf.donacion.seleccion_donante',compact('solicitud'));
        //$pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . '' . '|Página {PAGENO} de {nbpg}');
        return $pdf->stream();
    }
}
