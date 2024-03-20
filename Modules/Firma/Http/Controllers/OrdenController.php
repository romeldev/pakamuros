<?php

namespace Modules\Firma\Http\Controllers;

use App\Core\Pktool;
use Illuminate\Routing\Controller;
use Modules\Firma\Http\Requests\OrdenRequest;
use Modules\Firma\Models\Orden;
use Illuminate\Http\Request;
use Modules\Firma\Events\FirmaErrorEvent;
use Modules\Firma\Events\FirmaSuccessEvent;
use Modules\Firma\Models\Documento;

class OrdenController extends Controller
{
    public function store(OrdenRequest $request)
    {
        $orden = Orden::generar($request->IdUsuario, $request->IdDocumentos);

        return response()->json($orden);
    }

    public function bajar($id)
    {
        // $path = 'D:\af0a3e790aec4138ab3304aba0f15796.7z';
        // return response()->download($path, 'af0a3e790aec4138ab3304aba0f15796.7z')->deleteFileAfterSend(false);

        $orden = Orden::findByUuid($id);
        $folder7z = $orden->generate7z();
        return response()->download($folder7z,  basename($folder7z))->deleteFileAfterSend(false);
    }

    public function subir(Request $request, $id)
    {
        $orden = Orden::findByUuid($id);

        $documentos = Documento::whereIn('IdDocumento', $orden->Info['IdDocumentos'])->get();

        $response = [
            'headers' => $request->header(),
            'body' => $request->all(),
        ];

        // Guardar el archivo comprimido (7z)
        $file = $request->file('file');

        $path = storage_path('app/firma/tmp/firmado_'.uniqid().'.7z');
        file_put_contents($path, $file->get());

        $input = $path;
        $output = str_replace('.7z', '', $path);

        Pktool::exec([
            'action' => 'sevenunzipped',
            'input' => $input,
            'output' => $output,
        ]);

        // $output = 'C:\laragon\www\pakamuros\storage\app\firma\tmp\firmado_65faf451b26fb';

        // iterar sobre cada archivo dentro de la carpeta output
        $files = scandir($output);
        foreach ($files as $file) {
            if ($file == '.' || $file == '..') continue;

            //verificar que sea un pdf
            $ext = pathinfo($file, PATHINFO_EXTENSION);
            if($ext=='pdf'){
                $path = $output . DIRECTORY_SEPARATOR . $file;

                $name = pathinfo($path, PATHINFO_FILENAME);

                $nameParts = explode('_', $name);

                $IdDocumento = $nameParts[1];

                $documento = $documentos->where('IdDocumento', $IdDocumento)->first();

                if($documento) {
                    // try {
                        $documento->update(['FechaActualizacion' => now()]);
                        $documento->saveBinary('Firmado', file_get_contents($path));
                    // } catch (\Exception $e) {
                    //     dd('Exception doc '.$documento->IdDocumento, $e->getMessage());
                    // }
                }

            }
        }

        $orden->Success = $response;
        $orden->save();

        event(new FirmaSuccessEvent($orden->IdUsuario, $response['body']));
        return response()->json(['message' => 'recibido!']);
    }

    public function error(Request $request, $id)
    {
        $orden = Orden::findByUuid($id);

        $response = [
            'headers' => $request->header(),
            'body' => $request->all(),
        ];

        // $path = storage_path('app/firma/error.log');
        // file_put_contents($path, json_encode($response, JSON_PRETTY_PRINT));

        $orden->Error = $response;
        $orden->save();
        event(new FirmaErrorEvent($orden->IdUsuario, $response['body']));
        return response()->json(['message' => 'recibido!']);
    }

    // para un zip
    public function urlData($id)
    {
        $orden = Orden::findByUuid($id);

        $data = $orden->config();

        $dataDemo = $this->demoOrdenConfig($orden->Uuid);

        $data64 = base64_encode(json_encode($data, JSON_UNESCAPED_SLASHES));

        return response()->json([
            'dataDemo' => $dataDemo,
            'data' => $data,
            'dataB64' => $data64,
        ]);
    }

    public function demoOrdenConfig($id)
    {
        // return [
        //     "token" => "123456",
        //     "fecha" => "2024-03-19 10:26:36",
        //     "ruc" => "20165645325",
        //     "dni" => "72918104",
        //     "pagina" => 1,
        //     "expedientestamp" => "",
        //     "numerostamp" => "",
        //     "fechastamp" => "Jaen, 19 de marzo de 2024",
        //     "local" => "Hospital General de Jaén",
        //     "localfull" => "Hospital General de Jaén",
        //     "firmamasiva" => true,
        //     "firmatitularavanzada" => false,
        //     "esmultiple" => false,
        //     "esmultipledestino" => false,
        //     "modo" => "FTauto",
        //     "razon" => "Soy el autor del documento",
        //     "numerar" => false,
        //     "stampposxy" => true,
        //     "firmax" => -200,
        //     "firmay" => 500,
        //     "firmaw" => 140,
        //     "firmah" => 34,
        //     "rutabajada" => url("/api/firma/ordenes/$id/bajar"),
        //     "rutasubida" => url("/api/firma/ordenes/$id/subir"),
        //     "rutaerror" => url("/api/firma/ordenes/$id/error"),
        //     "rutalogos" => "https://testmad3.hospitaljaen.gob.pe",
        //     "logos" => [
        //         "firma" => "/media/firmas/firma.png",
        //         "sello_cargo" => "/media/firmas/sello_cargo.png",
        //         "sello_observado" => "/media/firmas/sello_observado.png",
        //         "sello_vb" => "/media/firmas/sello_vb.png",
        //         "sello_firma_ad" => "/media/firmas/sello_firma_ad.png"
        //         ],
        //     "novalidarfirmante" => true,
        // ];

        return [
            "token" => "e999205aa53b55e628a012ed1f939d366e84b655",
            "fecha" => "2024-03-15 14:42:44",
            "ruc" => "20453744168",
            "dni" => "41051886",
            "pagina" => 1,
            "expedientestamp" => "",
            "numerostamp" => "",
            "fechastamp" => "Cajamarca, 15 de marzo de 2024",
            "local" => "SEDE - DIR. REG. TRANSF. DIG. - Técnico en Informática",
            "localfull" => "Sede Regional - DIRECCIÓN REGIONAL DE TRANSFORMACIÓN DIGITAL - Técnico en Informática",
            "firmamasiva" => true,
            "firmatitularavanzada" => false,
            "esmultiple" => false,
            "esmultipledestino" => false,
            "modo" => "FTauto",
            "razon" => "Soy el autor del documento",
            "numerar" => false,
            "stampposxy" => true,
            "firmax" => -200,
            "firmay" => 500,
            "firmaw" => 140,
            "firmah" => 34,
            "rutabajada" => url("/api/firma/ordenes/$id/bajar"),
            "rutasubida" => url("/api/firma/ordenes/$id/subir"),
            "rutaerror" => url("/api/firma/ordenes/$id/error"),
            "rutalogos" => "https://testmad3.hospitaljaen.gob.pe",
            "logos" => [
                "firma" => "/media/firmas/firma.png",
                "sello_cargo" => "/media/firmas/sello_cargo.png",
                "sello_observado" => "/media/firmas/sello_observado.png",
                "sello_vb" => "/media/firmas/sello_vb.png",
                "sello_firma_ad" => "/media/firmas/sello_firma_ad.png"
                ],
            "novalidarfirmante" => true,
        ];
    }

    //para un pdf
    public function urlData2($id)
    {
        $orden = Orden::findByUuid($id);

        $id = $orden->Uuid;

        $data = [
            "token" => '123456',
            "rutabajada" => url("/api/firma/ordenes/$id/bajar"),
            "rutasubida" => url("/api/firma/ordenes/$id/subir"),
            "rutaerror" => url("/api/firma/ordenes/$id/error"),
            "rutalogos" => "https://testmad3.hospitaljaen.gob.pe",
            "logos" => [
               "firma" => "/media/001047/firmas/firma.png",
               "sello_cargo" => "/media/001047/firmas/sello_cargo.png",
               "sello_observado" => "/media/001047/firmas/sello_observado.png",
               "sello_vb" => "/media/001047/firmas/sello_vb.png",
               "sello_firma_ad" => "/media/001047/firmas/sello_firma_ad.png"
            ],
            "fecha" => "2024-02-07 11:57:27",
            "ruc" => "20453744168",
            "dni" => "72918104",
            "pagina" => 1,
            "expedientestamp" => "001047-2024-000055",
            "numerostamp" => "INFORME N° D1-2024-GR.CAJ-DRS-HGJ-A-UCTI/RHDR",
            "fechastamp" => "Cajamarca, 07 de febrero de 2024",
            "local" => "Hospital Jaén - UCTI - Ing. Sist. ANALISTA DE DATOS",
            "localfull" => "Hospital General Jaén - UNIDAD DE COMUNICACIONES Y TECNOLOGIAS DE LA INFORMACION - Ingeniero de Sistemas ANALISTA DE DATOS",
            "firmamasiva" => false,
            "firmatitularavanzada" => false,
            "esmultiple" => false,
            "esmultipledestino" => false,
            "modo" => "FT",
            "razon" => "Soy el autor del documento",
            "numerar" => true,
            "stampposxy" => false,
            "firmax" => -217,
            "firmay" => 105,
            "firmaw" => 120,
            "firmah" => 34,
            "novalidarfirmante" => true
        ];

        $data64 = base64_encode(json_encode($data, JSON_UNESCAPED_SLASHES));

        return response()->json([
            'data' => $data,
            'dataB64' => $data64,
        ]);
    }
}
