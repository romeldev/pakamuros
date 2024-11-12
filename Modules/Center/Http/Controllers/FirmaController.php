<?php

namespace Modules\Center\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FirmaController extends Controller
{

    public function getToken()
    {
        return "eyJhbGciOiJFUzUxMiIsInR5cCI6IkpXVCIsImtpZCI6IjE2NTUzMjY3MTI3NDEifQ.eyJpc3MiOiJQbGF0YWZvcm1hIE5hY2lvbmFsIGRlIEZpcm1hIERpZ2l0YWwgLSBGaXJtYSBQZXLDuiIsInN1YiI6IkZpcm1hZG9yIiwiZXhwIjoxNzMxNTAzODM5LCJpYXQiOjE3MzE0MTc0MzksImp0aSI6IlRzWVlRaTVRbHpJd01qTXdNRGc1TmpNd3o3aUVyOWoxbXciLCJ2ZXIiOiIxLjAuMCYxLjEuMCIsImVudCI6ImVudGl0eV90eXBlPVNpbiBlc3BlY2lmaWNhciwgZW50aXR5PUhvc3BpdGFsIEdlbmVyYWwgRGUgSmHDqW4sIGluaXRpYWxzPUhHSiwgZG9jdW1lbnQ9MjAyMzAwODk2MzAiLCJhcHAiOiJQQUtBTVVST1MgU09GVCIsImFpZCI6IjNoMFZtaitwNDFGWGZJTzBxeHFzTGZNQzJ6SHZXVEJpcUpRY2NISkVUK2dOd3o5eHp2U0RBZkkvNGhYYTZ0TG0iLCJ0b2siOiJKdkt4SmJ6SzJHV0lEVWJydGpVaXNHcVdVMkE2U2J0NFR5d0gwOXR0ZzhKZ1M3dkRwRE84MjlJTWxlRS9HU1hlTXpHaXd4aThBY3Qyd0dpZHdDRVVDUT09IiwibXdzIjoiNDVzbTdpUUxkd3FpaTY0Tm15SmxrZEYwM3BDR2JBbzRueEg5V0lKdEVNZXdsTkJmcTd2bXVnbGpsZERwek5BajA0dnhQanJrK1BzZDJXbnhpdEg2Rmc9PSJ9.APDOptiDNIFwCEdDJ45R2OjM7PRXkRS5JomcCsJQkXaJdq_i_Rwqn0_-ZMKbqsmXJWqyk1t1h27yPVEVtVoGWYkCAElSdEQ0tEX9TLapmSjK3PIK2hX3YmvoZ7eK59v8U_6-ig6UtQL39d0TxlaT9K2MA6WHuk4zN8JFLB-MxXi3ZZWp";
    }

    public function getBaseUrl()
    {
        return "http://192.168.27.145";
        // return "http://pakamuros.test";
    }

    public function config()
    {
        $data = [
            "param_url" => $this->getBaseUrl()."/api/center/firma/param",
            "param_token" => "123456789",
            "param_token" => $this->getToken(),
            "document_extension" => "pdf"
        ];

        $data = base64_encode(json_encode($data));

        return response()->json($data);
    }

    public function param()
    {
        // un solo documento (PDF)
        // $data = [
        //     "signatureFormat" => "PAdES",
        //     "signatureLevel" => "B",
        //     "signaturePackaging" => "enveloped",
        //     "documentToSign" => $this->getBaseUrl()."/api/center/firma/demo",
        //     "certificateFilter" => ".*",
        //     "webTsa" => "",
        //     "userTsa" => "",
        //     "passwordTsa" => "",
        //     "theme" => "claro",
        //     "visiblePosition" => true,
        //     "contactInfo" => "",
        //     "signatureReason" => "Soy el autor de este documento",
        //     "bachtOperation" => false,
        //     "oneByOne" => true,
        //     "signatureStyle" => 1,
        //     "imageToStamp" => $this->getBaseUrl()."/logo/app-128.png",
        //     "stampTextSize" => 14,
        //     "stampWordWrap" => 37,
        //     "role" => "Analista de Sistemas",
        //     "stampPage" => 1,
        //     "positionx" => 20,
        //     "positiony" => 20,
        //     "uploadDocumentSigned" => $this->getBaseUrl()."/api/center/firma/upload/162",
        //     "certificationSignature" => false,
        //     "token" => $this->getToken(),
        // ];

        // un lote de documentos (7z)
        $data = [
            "signatureFormat" => "PAdES",
            "signatureLevel" => "B",
            "signaturePackaging" => "enveloped",
            "documentToSign" => $this->getBaseUrl()."/api/center/firma/demo",
            "certificateFilter" => ".*",
            "webTsa" => "",
            "userTsa" => "",
            "passwordTsa" => "",
            "theme" => "claro",
            "visiblePosition" => true,
            "contactInfo" => "",
            "signatureReason" => "Soy el autor de este documento",
            "bachtOperation" => true, // firma en lote (7z)
            "oneByOne" => false, // false: para especificar la firma una sola vez
            "signatureStyle" => 1,
            "imageToStamp" => $this->getBaseUrl()."/logo/app-128.png",
            "stampTextSize" => 14,
            "stampWordWrap" => 37,
            "role" => "Analista de Sistemas",
            "stampPage" => 1,
            "positionx" => 20,
            "positiony" => 20,
            "uploadDocumentSigned" => $this->getBaseUrl()."/api/center/firma/upload/162",
            "certificationSignature" => false,
            "token" => $this->getToken(),
        ];

        // $data = [
        //     'param_token' => '123456789',
        //     'response' => $data
        // ];

        $data = base64_encode(json_encode($data));

        return $data;
    }

    public function demo()
    {
        // un solo documento (PDF)
        // $path = __DIR__ . "/Example/demo.pdf";
        // return response()->file($path);

        // un lote de documentos (7z)
        // $path = __DIR__ . "/Example/varios.7z";
        $path = __DIR__ . "/Example/Documentos.zip";
        return response()->file($path);


        
    }

    public function upload(Request $request, $id)
    {
        $file = $request->file('signed_file');
        $extension = $file->extension();
        $filename = $file->getClientOriginalName();

        // escribir en el log de laravel
        \Log::info('Upload firma', [
            'id' => $id,
            'request' => $request->all(),
            'extension' => $extension,
            'filename' => $filename,
        ]);


        $file->storeAs('firma', $id . '.'.$extension);


        return response()->json([
            'status' => 'success',
            'message' => 'Firma guardada correctamente'
        ]);
    }
}
