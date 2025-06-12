<?php

namespace Modules\SISPRO\Http\Controllers;

use App\Services\OpenClinic;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\SISPRO\Http\Requests\PaqueteRequest;
use Modules\SISPRO\Http\Resources\PaqueteResource;
use Modules\SISPRO\Http\Resources\PaqueteShowResource;
use Modules\SISPRO\Models\Paquete;
use App\SIGH\Models\Common\Auditoria;
use Illuminate\Support\Facades\Http;

class PaqueteController extends Controller
{
    public function index(Request $request)
    {
        $data = Paquete::where('Provider', '<>', 'SETISIS')
            ->with(['Resumen', 'EstadoEnvio'])
            ->when($request->FechaRegistro, function($query, $value) {
                $query->whereDate('FechaRegistro', $value);
            })
            ->when($request->NombrePaquete, function($query, $value) {
                $query->where('Nombre', 'like', "%$value%");
            })
            ->orderBy('Nombre', 'desc')
            ->paginate($request->itemsPerPage?? 10)
            ;

        $request->tramas = $this->consultarTramas( $data->pluck('Nombre')->toArray() );

        return PaqueteResource::collection($data);
    }

    public function store(PaqueteRequest $request)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete = (new Paquete())->saveData($request);
            $a = Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // return new PaqueteResource($paquete);
            DB::connection('sispro')->commit();
            return new PaqueteResource($paquete);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(PaqueteRequest $request, Paquete $paquete)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete->saveData($request);
            $a = Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // return new PaqueteResource($paquete);
            DB::connection('sispro')->commit();
            return new PaqueteResource($paquete);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Paquete $paquete )
    {
        $paquete->load(['Estado']);
        return new PaqueteShowResource($paquete);
    }

    public function destroy(Paquete $paquete)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $deleted = $paquete->deleteData();
            $a = Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // return response()->json(['data' => $deleted]);
            DB::connection('sispro')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function enviar(Paquete $paquete)
    {
        // return response()->json(['data' => $this->fakeResponseEnvio()]);
        DB::connection('sispro')->beginTransaction();
        try {
            $envio = $paquete->enviar();
            dd($envio);
            // $request->tramas = $this->consultarTramas( [$paquete->nombre] );
            $data = [
                'envio' => $envio,
                'paquete' => new PaqueteResource($paquete)
            ];

            DB::connection('sispro')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function consultar(Paquete $paquete)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $consulta = $paquete->consultar();
            $data = [
                'consulta' => $consulta,
                'paquete' => new PaqueteResource($paquete)
            ];
            // return response()->json(['data' => $data]);
            DB::connection('sispro')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function generateZip(Paquete $paquete)
    {
        $x = $paquete->buildZip();
        return response()->json(['data' => 'Paquete generado!']);
    }

    public function downloadZip(Paquete $paquete)
    {
        // $filepath = $paquete->Filepath;
        // $filepath = $paquete->FilepathRespaldo;
        $filepath = $paquete->FilepathGenerados;

        $archivo = file_get_contents($filepath);

        $contentType = mime_content_type($filepath);

        return response($archivo, 200)
            ->header('Content-Type', $contentType)
            ->header('Content-Disposition', 'attachment; filename="'.$paquete->Nombre.'"');
    }

    public function consultarObservacionesOc(Paquete $paquete)
    {
        $openClinic = new OpenClinic();
        $res = $openClinic->consultarObservaciones($paquete->Nombre);
        $res['paquete'] = new PaqueteResource($paquete);
        return response()->json(['data' => $res]);
    }

    public function isJson($string) {
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }

    public function observacionesTrama(Paquete $paquete)
    {
        $data = [
            'status' => false,
            'message' => 'No se encontraron observaciones',
            'data' => null,
        ];

        if( param('ARFSIS.PKOC_ACTIVO') && ($url=param('ARFSIS.PKOC_URL')) ) {
            try {
                $url = $url.'/api/tramas/'.$paquete->Nombre;
                $res = Http::post($url);
                if($res->status() == 200){
                    $trama = $res->json()['data'];

                    if(count($trama['atenciones'])) {
                        $trama['atenciones'] = collect($trama['atenciones'])->map(function($atencion) {
                            $observacion = $atencion['observacion']?? "";
                            if(!is_array($observacion)) {
                                $observacion = json_decode($observacion);
                            }
                            return [
                                'id' => $atencion['id']?? null,
                                'lote' => $atencion['lote']?? null,
                                'correlativo' => $atencion['correlativo']?? null,
                                'renaes' => $atencion['renaes']?? null,
                                'observacion' => $observacion,
                            ];
                        })->toArray();
                    }

                    $data['status'] = true;
                    $data['message'] = 'Consulta existosa!';
                    $data['data'] = $trama;
                }
            } catch (\Exception $e) {
                $data['message'] = $e->getMessage();
            }
        }

        return response()->json(['data' => $data]);
    }

    public function consultarTramas($paquetes=[])
    {
        $data = [];

        if(count($paquetes) && param('ARFSIS.PKOC_ACTIVO') && ($url=param('ARFSIS.PKOC_URL'))) {
            try {
                $url = $url.'/api/tramas/progreso';
                $res = Http::timeout(10)->post($url, [
                    'paquetes' => $paquetes
                ]);
                if($res->status() == 200){
                    $data = $res->json()['data'];
                }
            } catch (\Exception $e) {
                // dd($e->getMessage());
            }
        }

        return collect($data);
    }
}


