<?php

namespace Modules\Refcon\Http\Controllers;

use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Http\Requests\BandejaReferidoEnviadoRequest;
use Modules\Refcon\Http\Requests\ReferenciaBuscarCuentaRequest;
use Modules\Refcon\Http\Requests\ReferenciaRequest;
use Modules\Refcon\Http\Resources\ReferenciaResource;
use Modules\Refcon\Http\Resources\ReferenciaShowResource;
use Modules\Refcon\Models\EstadoReferencia;
use Modules\Refcon\Models\Referencia;
use Modules\Refcon\Services\RefconServiceImpl;

class ReferenciaController extends Controller
{
    public function index(Request $request)
    {   
        $data = Referencia::query()
        ->with([
            'Atencion.Cuenta',
            'IpressDestino',
            'SolicitudPaciente',
            'ResponsableSolicitud',
            'Condicion',
            'Calificacion',
            'Estado',
        ])
        ->when($request->BuscarPor=='Numero' && $request->BuscarTexto, function($query) use ($request){
            $query->where('Numero', $request->BuscarTexto);
        })
        ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query) use ($request){
            $query->whereHas('Atencion', function($query) use ($request){
                $query->where('IdCuentaAtencion', $request->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function($query) use ($request){
            $query->whereHas('Paciente', function($query) use ($request){
                $query->where('NroHistoria', $request->BuscarTexto);
            });
        })
        ->when(trim($request->IdEstado)!=='', function($query) use ($request){
            $query->where('IdEstado', $request->IdEstado);
        })
        ->orderBy('FechaRegistro', 'desc')
        ->paginate($request->itemsPerPage?? 10);

        return ReferenciaResource::collection($data);
    }

    public function store(ReferenciaRequest $request)
    {
        DB::beginTransaction();
        try {
            $referencia = (new Referencia())->saveData($request);
            DB::commit();
            return new ReferenciaResource($referencia);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ReferenciaRequest $request, Referencia $referencia)
    {
        DB::beginTransaction();
        try {
            $referencia->saveData($request);
            // return new ReferenciaResource($referencia);
            DB::commit();
            return new ReferenciaResource($referencia);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Referencia $referencia)
    {
        return new ReferenciaShowResource($referencia);
    }

    public function trama(Referencia $referencia)
    {
        return response()->json($referencia->buildTrama());
    }

    public function destroy(Request $request, Referencia $referencia)
    {
        DB::beginTransaction();
        try {
            $deleted = $referencia->deleteData($request);
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function reporte($id)
    {
        $referencia = Referencia::find($id);

        $codigoRenaes = param('DATOS_GENERALES.COD RENAES');

        $view = view('refcon::reports.referencia', compact('referencia', 'codigoRenaes'))->render();

        if(request()->format=='html'){
            return $view;
        }


        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '5mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '0');
        $pdf->loadHTML($view);
        return $pdf->inline("REFERENCIA.pdf");
    }

    public function solicitud(Request $request, Atencion $atencion)
    {
        $codigoRenaes = param('DATOS_GENERALES.COD RENAES');
        $establecimientoOrigen = Establecimiento::firstWhere('Codigo', $codigoRenaes);

        $establecimientoDestino = null;
        if($atencion->DatosAdicionales->IdTipoReferenciaDestino){
            $establecimientoDestino = $atencion->DatosAdicionales->IdTipoReferenciaDestino===1?
                $atencion->DatosAdicionales->establecimientoDestino:
                $atencion->DatosAdicionales->establecimientoNoMinsaDestino;
        }


        $view = view('refcon::reports.referencia', compact('atencion', 'establecimientoOrigen', 'establecimientoDestino'))->render();

        if(request()->format=='html'){
            return $view;
        }


        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '5mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '0');
        $pdf->loadHTML($view);
        return $pdf->inline("REFERENCIA.pdf");
    }

    public function send(Referencia $referencia)
    {
        DB::beginTransaction();
        try {
            $send = $referencia->enviar();
            $data = [
                'send' => $send,
                'referencia' => new ReferenciaResource($referencia),
            ];

            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function estadoReferencia(Referencia $referencia)
    {
        $servicioRefcon = new ServicioRefcon();
      
        $res = $servicioRefcon->estadoReferencia($referencia->IdReferenciaRefcon);

        if($res['success']){
            $data = $res['data'];

            $descEstado = explode(' ', $data['estado']);
            $descEstado = count($descEstado)>1? $descEstado[1]: $descEstado[0];

            $estadoReferencia = EstadoReferencia::where('Descripcion', $data['estado'])->first();
            $referencia->IdEstado = $estadoReferencia? $estadoReferencia->IdEstado: null;
            $referencia->ResConsulta = $res;
            $referencia->FechaConsulta = now();
            $referencia->save();
        }

        $res['referencia'] = new ReferenciaResource($referencia);

        return response()->json($res);
    }

    public function buscarCuenta(ReferenciaBuscarCuentaRequest $request)
    {
        $atencion = Atencion::where('IdCuentaAtencion', $request->NroCuenta)->first();
        $referencia = new Referencia();
        $referencia->build($atencion->IdAtencion);
        return new ReferenciaShowResource($referencia);
    }

    public function bandejaEnviados(BandejaReferidoEnviadoRequest $request){

        $data = [
            'codUnicoOrigen' => $request->CodigoIpressOrigen,
            'upsOrigen' => $request->CodigoUpsOrigen,
            'fechaInicio' => Carbon::create($request->FechaInicio)->format('Ymd'),
            'fechaFin' => Carbon::create($request->FechaFin)->format('Ymd'),
            'limite' => $request->Limite,
            'pagina' => $request->Pagina,

        ];
        $servicio = new RefconServiceImpl();

        $res = $servicio->consultaBandejaReferidosEnviados($data);
        return response()->json($res);

    }

    /*public function consultaReferencia(Request $request)
    {
        $servicioRefcon = new ServicioRefcon();

        if($request->TipoConsulta==='consultaReferenciaPaciente') {

            $res = $servicioRefcon->consultaReferenciaPaciente(
                $request->CodigoEstab,
                $request->IdTipoDocumento,
                $request->NumeroDocumento,
            );

            if($res['success']){
                $data = collect($res['data'])->sortBy('fechaEnvio')->values();
                $res['data'] = ConsultaReferenciaResource::collection($data);
            }
            return response()->json($res);
        }

        if($request->TipoConsulta==='consultaReferencia') {

            $res = $servicioRefcon->consultaReferencia(
                $request->CodigoEstab,
                $request->IdTipoDocumento,
                $request->NumeroDocumento,
            );

            if($res['success']){
                $res['data'] = [$res['data']];
                $data = collect($res['data'])->sortBy('fechaEnvio')->values();
                $res['data'] = ConsultaReferenciaResource::collection($data);
            }
            return response()->json($res);
        }
    }*/
}
