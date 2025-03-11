<?php

namespace Modules\Imagenologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getEstudiosRealizados(Request $request)
    {
        try {
            $pacienteId = $request->IdPaciente;
            $url_srv = \Modules\Common\Models\Parametro::findKey('DICOM_SRV.UrlService');
            $url = "$url_srv/api/dicom/records?show_pdfs=true&patient_id=$pacienteId";
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])->get($url);
            $code = $response->status();
            $data = $response->json();

            if ($code == 200) {
                if (count($data) > 0) {
                    $data = [
                        'data' => $data,
                        'host' => $url_srv
                    ];
                    return response()->json($data, 200);
                } else {
                    return response()->json(['message' => 'No se encontraron estudios realizados'], 404);
                }
            } else {
                return response()->json($response->json(), 500);
            }
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function getReportesRealizados(Request $request)
    {
        try {
            $StudyHash = $request->StudyHash;
            $url_srv = \Modules\Common\Models\Parametro::findKey('DICOM_SRV.UrlService');
            $url = "$url_srv/api/dicom/reports/$StudyHash";
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])->get($url);
            $code = $response->status();
            $data = $response->json();

            if ($code == 200) {
                if (count($data) > 0) {
                    return response()->json($data, 200);
                } else {
                    return response()->json(['message' => 'No se encontraron estudios realizados'], 404);
                }
            } else {
                return response()->json($response->json(), 500);
            }
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function showReport(Request $request)
    {
        try {
            $hash = $request->hash;
            $url_srv = \Modules\Common\Models\Parametro::findKey('DICOM_SRV.UrlService');
            $url = "$url_srv/api/dicom/report/$hash";
            $pdfContent = Http::get($url)->body();
            return response($pdfContent, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="report.pdf"');
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
