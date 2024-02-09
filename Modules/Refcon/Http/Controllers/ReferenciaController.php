<?php

namespace Modules\Refcon\Http\Controllers;

use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\Establecimiento;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Http\Requests\BuscarCuentaRequest;
use Modules\Refcon\Http\Requests\ReferenciaRequest;
use Modules\Refcon\Http\Resources\ConsultaReferenciaResource;
use Modules\Refcon\Http\Resources\ReferenciaResource;
use Modules\Refcon\Http\Resources\ReferenciaShowResource;
use Modules\Refcon\Models\EstadoReferencia;
use Modules\Refcon\Models\Referencia;

class ReferenciaController extends Controller
{
    public function index(Request $request)
    {
        $data = Referencia::query()
            ->with([
                'Atencion.Cuenta',
                'EstabOrigen',
                'EstabDestino',
                'Especialidad',
                'Paciente',
                'EstadoReferencia',
                'Paciente',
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
            ->orderBy('IdReferencia', 'desc')
            ->paginate($request->itemsPerPage?? 10);

        return ReferenciaResource::collection($data);
    }

    public function store(ReferenciaRequest $request)
    {
        DB::beginTransaction();
        try {
            $referencia = (new Referencia())->saveData($request);
            // return new ReferenciaResource($referencia);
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
        return response()->json($referencia->trama);
    }

    public function destroy(Request $request, Referencia $referencia)
    {
        DB::beginTransaction();
        try {
            $deleted = $referencia->deleteData($request);
            return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function solicitud(Request $request, Atencion $atencion)
    {

        // dd($atencion->DestinoAtencion->Descripcion);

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


    public function enviar(Referencia $referencia)
    {
        $servicioRefcon = new ServicioRefcon();
        // dd($referencia->trama);

        $res = $servicioRefcon->generaReferencia($referencia->trama);


        if($res['success']){
            $data = $res['data'];
            $referencia->Numero = $data['nro_referencia'];
            $referencia->IdReferenciaRefcon = $data['idReferencia'];
            $referencia->ResEnvio = $res;
            $referencia->FechaEnvio = now();
            $referencia->save();
            // dd($res['data'], $data['nro_referencia'], $referencia->toArray());

        }

        $res['referencia'] = new ReferenciaResource($referencia);

        return response()->json($res);
    }

    public function estadoReferencia(Referencia $referencia)
    {
        $servicioRefcon = new ServicioRefcon();
      
        $res = $servicioRefcon->estadoReferencia($referencia->IdReferenciaRefcon);

        if($res['success']){
            $data = $res['data'];
            $estadoReferencia = EstadoReferencia::where('Descripcion', $data['estado'])->first();
            $referencia->IdEstado = $estadoReferencia? $estadoReferencia->IdEstado: null;
            $referencia->ResConsulta = $res;
            $referencia->FechaConsulta = now();
            $referencia->save();
        }

        $res['referencia'] = new ReferenciaResource($referencia);

        return response()->json($res);
    }

    public function buscarCuenta(BuscarCuentaRequest $request)
    {
        $atencion = Atencion::where('IdCuentaAtencion', $request->NumeroCuenta)->first();
        $referencia = new Referencia();
        $referencia->build($atencion->IdAtencion);
        return new ReferenciaShowResource($referencia);
    }

    public function consultaReferencia(Request $request)
    {

        $servicioRefcon = new ServicioRefcon();

        if($request->TipoConsulta==='consultaReferenciaPaciente') {

            $res = $servicioRefcon->consultaReferenciaPaciente(
                $request->CodigoEstab,
                $request->IdTipoDocumento,
                $request->NumeroDocumento,
            );

            $res['data'] = ConsultaReferenciaResource::collection($res['data']);
            return response()->json($res);
        }

        if($request->TipoConsulta==='consultaReferencia') {

            $res = $servicioRefcon->consultaReferencia(
                $request->CodigoEstab,
                $request->IdTipoDocumento,
                $request->NumeroDocumento,
            );

            if($res['success']) $res['data'] = [$res['data']];

            $res['data'] = ConsultaReferenciaResource::collection($res['data']);
            return response()->json($res);
        }

    }

    public function consultarManual(Request $request)
    {
        $api = "https://dservicios.minsa.gob.pe/mcs-sihce-refcon/refcon/integracion/v1.0/referencia/";

        $method = 'GET';

        if($request->TipoConsulta === 'consultaReferenciaPaciente' || $request->TipoConsulta === 'consultaReferencia'){
            $method = 'POST';
        }

        $api = $api.$request->TipoConsulta;

        // dd([
        //     'api' => $api,
        //     'establecimientoDestino' => $request->CodigoEstab,
        //     'numerodocumento' => $request->NumeroDocumento,
        //     'tipodocumento' => $request->IdTipoDocumento,
        // ]);

        $response = Http::withHeaders([
            'username' => 'usr_00004210',
            'Content-Type' => 'application/json',
        ])
        ->post($api, [
            'establecimientoDestino' => $request->CodigoEstab,
            'numerodocumento' => $request->NumeroDocumento,
            'tipodocumento' => $request->IdTipoDocumento,
        ]);

        dd($response->ok(), $response->status(), $response->json());
        


        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => $api,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_POSTFIELDS =>'{
            "establecimientoDestino": "'.$establecimientoDestino.'",
            "numerodocumento": "'.$nroDocumento.'",
            "tipodocumento": "'.$tipodocumento.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'username: usr_00006000',
            'Content-Type: application/json'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $data['data'] = json_decode($response, true);


        return response()->json($data);
    }
}
