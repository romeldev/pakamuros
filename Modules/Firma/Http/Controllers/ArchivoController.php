<?php

namespace Modules\Firma\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Firma\Events\FirmaErrorEvent;
use Modules\Firma\Events\FirmaSuccessEvent;
use Modules\Firma\Models\Archivo;
use ZipArchive;

class ArchivoController extends Controller
{
    public function bajar(Archivo $archivo)
    {
        $documento = $archivo->Documentos->first();

        $contents = $documento->Original;

        $title = 'ARCHIVO-'.$archivo->IdArchivo.'.pdf';

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.$title.'"');
        echo $contents;
        return;

        $documentos = $archivo->Documentos;

        $zipPath = Archivo::zipPath();

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'No se pudo crear el archivo ZIP');
        }

        $config = [];
        foreach ($documentos as $documento) {
            $codigo = 'doc_'.$documento->IdDocumento.'.pdf';
            $zip->addFromString($codigo, $documento->Original);
            $config[] = [
                'codigo' => $codigo,
                'titulo' => 'DOCUMENTO N°'.$documento->IdDocumento,
                'numerostamp' => 'DOCUMENTO N° D'.$documento->IdDocumento.'-2024-GR.CAJ-DRS-HGJ-A-UCTI/RHDR',
            ];
            break;
        }
        $zip->addFromString('config.txt', json_encode($config));

        $zip->close();

        // Descarga el archivo ZIP
        return response()->download($zipPath,  basename($zipPath))->deleteFileAfterSend(true);
    }

    public function bajarOne(Archivo $archivo)
    {
        $documento = $archivo->Documentos->first();

        $contents = $documento->Original;

        $title = 'ARCHIVO-'.$archivo->IdArchivo.'.pdf';

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.$title.'"');
        echo $contents;
        return;
    }

    public function subir(Request $request, Archivo $archivo)
    {
        event(new FirmaSuccessEvent(4792, 'Se firmo el documento!!!'));
        
        $headers = $request->header();
        $file = $request->file('file');

        $archivo->update(['Payload' => $headers]);

        $documento = $archivo->documentos->first();

        $documento->saveBinary('Firmado', $file->get());

        return response()->json(['success' => true]);
    }

    public function error(Request $request, Archivo $archivo)
    {
        event(new FirmaErrorEvent(4792, 'Error al firmar el documento'));

        
        $path = storage_path('app/firma/error_get.txt');
        $file = fopen($path, "w");
        fwrite($file, json_encode($request->all()));
        fclose($file);
        return response()->json(['success' => true]);
    }

    public function show(Archivo $archivo)
    {
        $id = $archivo->IdArchivo;

        $token = $archivo->Token;

        // dd($token);

        $data = [
            "token" => $token,
            "rutabajada" => url("/firma/archivos/$id/bajar"),
            "rutasubida" => url("/firma/archivos/$id/subir"),
            "rutaerror" => url("/firma/archivos/$id/error"),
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

        return response()->json(['data' => $data64]);
    }

    public function showOne(Archivo $archivo)
    {
        $id = $archivo->IdArchivo;

        $token = $archivo->Token;

        $firmamasiva = true;

        $data = [
            "token" => $token,
            "rutabajada" => url("/firma/archivos/$id/bajar"),
            "rutasubida" => url("/firma/archivos/$id/subir"),
            "rutaerror" => url("/firma/archivos/$id/error"),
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

        $data64 = base64_encode(json_encode($data));

        return response()->json(['data' => $data64]);
    }
}
