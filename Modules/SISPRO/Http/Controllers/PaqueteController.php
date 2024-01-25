<?php

namespace Modules\SISPRO\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\SISPRO\Http\Requests\PaqueteRequest;
use Modules\SISPRO\Http\Resources\PaqueteResource;
use Modules\SISPRO\Http\Resources\PaqueteShowResource;
use Modules\SISPRO\Models\Paquete;

class PaqueteController extends Controller
{
    public function index(Request $request)
    {
        $data = Paquete::query()
            ->with(['Resumen', 'EstadoEnvio'])
            ->orderBy('Nombre', 'desc')
            ->paginate($request->itemsPerPage?? 10)
            ;

        return PaqueteResource::collection($data);
    }

    public function store(PaqueteRequest $request)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete = (new Paquete())->saveData($request);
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

            DB::connection('sispro')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function downloadZip(Paquete $paquete)
    {
        $filepath = $paquete->Filepath;

        // retornar el archivo para descargar
        // return response()->download($filepath);

        $archivo = file_get_contents($filepath);

        $contentType = mime_content_type($filepath);

        // enviar el nombre del archivo en el reponse
        return response($archivo, 200)->header('Content-Type', $contentType)->header('Content-Disposition', 'attachment; filename="'.$paquete->Nombre.'"');  

        return response($archivo, 200)->header('Content-Type', $contentType);
    }

    public function fakeResponseEnvio()
    {
        return  json_decode('{
            "Envio": {
              "status": true,
              "data": {
                "IdEstadoEnvio": "0",
                "Nombre": "0000421020230800005",
                "Respuesta": null,
                "PaqueteId": "491298"
              }
            },
            "Paquete": {
              "IdPaquete": 34,
              "Periodo": "2023-08",
              "FechaEnvio": "2023-08-10T19:53:00.000000Z",
              "CantATE": 2,
              "EstadoEnvio": {
                "IdEstado": 0,
                "Descripcion": "Datos exitosos",
                "Color": "4CAF50",
                "Local": false,
                "Icon": null
              },
              "Nombre": "0000421020230800005.zip",
              "Respuesta": null,
              "PaqueteId": "491298",
              "IdEstado": -1,
              "PasoId": null,
              "PasoDescripcion": null,
              "PasoEstado": null,
              "AteCargadas": null,
              "AteDuplicadas": null,
              "AteConsolidadas": null,
              "AteObservadas": null,
              "AteProduccion": null,
              "Observaciones": null,
              "FechaConsulta": null
            }
          }');
    }
}
