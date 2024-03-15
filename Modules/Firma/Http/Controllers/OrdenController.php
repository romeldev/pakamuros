<?php

namespace Modules\Firma\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Firma\Http\Requests\OrdenRequest;
use Modules\Firma\Models\Archivo;
use Modules\Firma\Models\Documento;
use Modules\Firma\Models\Orden;
use ZipArchive;


class OrdenController extends Controller
{
    public function store(OrdenRequest $request)
    {
        $orden = Orden::generar($request->IdUsuario, $request->IdDocumentos);

        return response()->json($orden);
    }


    public function bajar($id)
    {
        $orden = Orden::findByUuid($id);
        $documentos = Documento::whereIn('IdDocumento', $orden->Info['IdDocumentos'])->get();

        $config = $this->getDocConfig();
        $config = json_encode($config, JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);

        $zipPath = Orden::zipPath();

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'No se pudo crear el archivo ZIP');
        }

        $index = 5;
        foreach ($documentos as $documento) {
            $codigo = "documento_{$index}.pdf";
            // $contents = $documento->Original;
            $contents = file_get_contents("C:\\Users\\romel\\Desktop\\test firma grc\\documentos\\{$codigo}");

            $zip->addFromString($codigo, $contents);
            $index++;
        }
        $zip->addFromString('config.txt', $config);
        $zip->close();

        return response()->download($zipPath,  basename($zipPath))->deleteFileAfterSend(false);




        // $pathZip = 'C:/Users/romel/OneDrive/Documentos/af0a3e790aec4138ab3304aba0f15796.7z';
        // return response()->download($pathZip, 'documentos.7z');
    }

    public function subir()
    {

    }

    public function error()
    {

    }

    // para un zip
    public function urlData($id)
    {
        $orden = Orden::findByUuid($id);

        $id = $orden->Uuid;

        $data = [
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
                "novalidarfirmante" => true,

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
        ];

        $data64 = base64_encode(json_encode($data, JSON_UNESCAPED_SLASHES));

        return response()->json([
            'data' => $data,
            'dataB64' => $data64,
        ]);
    }

    public function getDocConfig()
    {
        return [
            "documentos" => [
                [
                    "token" => "e999205aa53b55e628a012ed1f939d366e84b655",
                    "fecha" => "2024-03-15 14:42:47",
                    "ruc" => "20453744168",
                    "dni" => "41051886",
                    "pagina" => 1,
                    "expedientestamp" => "",
                    "numerostamp" => " Solicitud de Viáticos",
                    "fechastamp" => "Cajamarca, 15 de marzo de 2024",
                    "local" => "SEDE - DIR. REG. TRANSF. DIG. - Técnico en Informática",
                    "localfull" => "Sede Regional - DIRECCIÓN REGIONAL DE TRANSFORMACIÓN DIGITAL - Técnico en Informática",
                    "firmamasiva" => false,
                    "firmatitularavanzada" => false,
                    "esmultiple" => false,
                    "esmultipledestino" => false,
                    "modo" => "FTauto",
                    "razon" => "Soy el autor del documento",
                    "numerar" => false,
                    "stampposxy" => true,
                    "firmax" => 115,
                    "firmay" => -105,
                    "firmaw" => 140,
                    "firmah" => 34,
                    "novalidarfirmante" => true,
                    "codigo" => 5,
                    "titulo" => "Ninguno"
                ],
                [
                    "token" => "e999205aa53b55e628a012ed1f939d366e84b655",
                    "fecha" => "2024-03-15 14:42:47",
                    "ruc" => "20453744168",
                    "dni" => "41051886",
                    "pagina" => 1,
                    "expedientestamp" => "",
                    "numerostamp" => " Declaración Jurada",
                    "fechastamp" => "Cajamarca, 15 de marzo de 2024",
                    "local" => "SEDE - DIR. REG. TRANSF. DIG. - Técnico en Informática",
                    "localfull" => "Sede Regional - DIRECCIÓN REGIONAL DE TRANSFORMACIÓN DIGITAL - Técnico en Informática",
                    "firmamasiva" => false,
                    "firmatitularavanzada" => false,
                    "esmultiple" => false,
                    "esmultipledestino" => false,
                    "modo" => "FTauto",
                    "razon" => "Soy el autor del documento",
                    "numerar" => false,
                    "stampposxy" => true,
                    "firmax" => 200,
                    "firmay" => -150,
                    "firmaw" => 140,
                    "firmah" => 34,
                    "novalidarfirmante" => true,
                    "codigo" => 6,
                    "titulo" => "Ninguno"
                ]
            ]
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
