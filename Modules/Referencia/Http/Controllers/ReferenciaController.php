<?php

namespace Modules\Referencia\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\Establecimiento;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Referencia\Http\Requests\ReferenciaRequest;
use Modules\Referencia\Http\Resources\ReferenciaResource;
use Modules\Referencia\Http\Resources\ReferenciaShowResource;
use Modules\Referencia\Models\Referencia;

class ReferenciaController extends Controller
{
    public function index(Request $request)
    {
        $data = Referencia::query()
            ->paginate($request->itemsPerPage?? 10);

        return ReferenciaResource::collection($data);
    }

    public function store(ReferenciaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $referencia = (new Referencia())->saveData($request);
            // return new ReferenciaResource($referencia);
            DB::connection('sigh')->commit();
            return new ReferenciaResource($referencia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ReferenciaRequest $request, Referencia $referencia)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $referencia->saveData($request);
            // return new ReferenciaResource($referencia);
            DB::connection('sigh')->commit();
            return new ReferenciaResource($referencia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Referencia $referencia)
    {
        return new ReferenciaShowResource($referencia);
    }

    public function destroy(Request $request, Referencia $referencia)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $referencia->deleteData($request);
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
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


        $view = view('referencia::reports.referencia', compact('atencion', 'establecimientoOrigen', 'establecimientoDestino'))->render();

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


    public function consultar(Request $request)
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
