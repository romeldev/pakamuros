<?php

namespace Modules\Firma\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\Empleado;
use Modules\Firma\Events\SignatureProcess;
use Modules\Firma\Services\FirmaPeruService;
use Modules\Firma\Services\SevenZipService;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\File;
use Modules\Firma\Models\Doc;

class FirmaController extends Controller
{

    public function workspace($token)
    {
        $payload = JWTAuth::setToken($token)->getPayload();

        $port = FirmaPeruService::port();

        $baseUrl = $payload['meta']? $payload['meta']->origin: 'http://example.com';

        $param = [
            "param_url" => "{$baseUrl}/api/firma/param/{$token}",
            "param_token" => "123456789",
            "document_extension" => "pdf"
        ];
        $param = base64_encode(json_encode($param));
        return view('firma::workspace', compact('port', 'param', 'token'));
    }

    public function param($token)
    {
        $payload = JWTAuth::setToken($token)->getPayload();

        $userId = $payload['meta']->user_id;
        $user = User::find($userId);
        event(new SignatureProcess('signature.param', $user));

        $param = $payload['param']? (array) $payload['param']: [];

        // Adjuntar token del firmador
        $param['token'] = FirmaPeruService::token();

        $baseUrl = $payload['meta']? $payload['meta']->origin: 'http://example.com';

        // Adjuntar webhook de subida de archivos firmados
        if($param['uploadDocumentSigned']) {
            $param['uploadDocumentSigned'] = "{$baseUrl}/api/firma/upload/{$token}";
        }

        if($param['documentToSign'] === '_auto'){
            $param['documentToSign'] = "{$baseUrl}/api/firma/download/{$token}";
        }

        // dd($param);
        $data = base64_encode(json_encode($param));

        return response($data);
    }

    public function download($token)
    {
        $payload = JWTAuth::setToken($token)->getPayload();
        $meta = $payload['meta'];

        if( count($meta->docs) === 1) { // un solo documento (pdf)
            $metaDoc = $meta->docs[0];
            $doc = Doc::find($metaDoc->IdDoc);
            $fileName = $doc->IdDoc.'.pdf';
            $content = base64_decode($doc->Firmado?? $doc->Original);

            // devolver pdf de la url
            // $url = "https://pdfobject.com/pdf/sample.pdf";
            // $content = file_get_contents($url);


            header("Content-Type: application/pdf");
            header("Content-Disposition: inline; filename=\"sample.pdf\"");
            header("Content-Length: " . strlen($content));

            // Imprimir el contenido del PDF
            echo $content;
            exit;


            return response($content)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="'.$fileName.'"');

        }else{ // varios documentos (zip)
            $sevenZipService = new SevenZipService();
            $folderTemp = $sevenZipService->createTempFolder();

            foreach($meta->docs as $doc) {
                $doc = Doc::find($doc->IdDoc);
                $fileName = $doc->IdDoc.'.pdf';
                $content = base64_decode($doc->Firmado?? $doc->Original);
                $filePath = $folderTemp.DIRECTORY_SEPARATOR.$fileName;
                file_put_contents($filePath, $content);
            }

            $pathZip =  $sevenZipService->zipFolder($folderTemp);

            // Eliminar el folder temporal
            $sevenZipService->deleteFolder($folderTemp);

            return response()->download($pathZip)
                ->deleteFileAfterSend(true);
        }
    }

    public function upload(Request $request, $token)
    {
        $payload = JWTAuth::setToken($token)->getPayload();
        $userId = $payload['meta']->user_id;
        $user = User::find($userId);

        $this->saveFile($request, $payload);

        event(new SignatureProcess('signature.upload', $user));

        return response()->json([
            'status' => 'success',
            'message' => 'Firma guardada correctamente'
        ]);
    }

    public function saveFile($request, $payload)
    {
        $metaDocs = collect($payload['meta']->docs);
        $file = $request->file('signed_file');
        $ext = $file->extension();
        $filename = $file->getClientOriginalName();



        $fileExt = pathinfo($filename, PATHINFO_EXTENSION);

        \Log::info('Save pdf', [
            'ext' => $ext,
            'filename' => $filename,
            'metaDocs' => $metaDocs->first()->IdDoc,
            'fileExt' => $fileExt,
        ]);

        if( strtoupper($fileExt) === 'PDF') {

            $metaDoc = $metaDocs->first();
            $IdDoc = $metaDoc->IdDoc;

            $doc = Doc::findOrFail($IdDoc);

            // verificar que el documento no haya sido actualizado desde que empezo el proceso de firma
            if($metaDoc->UpdatedAt !== $doc->UpdatedAt->timestamp){
                throw new \Exception("El documento ($IdDoc) ha sido modificado desde que se inicio el proceso de firma");
            }

            $doc->Firmado = base64_encode(file_get_contents($file->path()));
            $doc->save();
        }

        if($ext === '7z') {
            $sevenZipService = new SevenZipService();
            $path = $sevenZipService->unzip($file->path());

            $files = File::allFiles($path);
            foreach($files as $file) {
                if($file->getExtension() === 'pdf') {
                    $filename = $file->getFilenameWithoutExtension();
                    $IdDoc = explode('[', $filename)[0];

                    $doc = Doc::findOrFail($IdDoc);

                    $metaDoc = $metaDocs->firstWhere('IdDoc', $IdDoc);

                    if(!$metaDoc) {
                        throw new \Exception("El documento ($IdDoc) no fue encontrado en la lista de documentos(meta) a firmar");
                    }

                    // verificar que el documento no haya sido actualizado desde que empezo el proceso de firma
                    if($metaDoc->UpdatedAt !== $doc->UpdatedAt->timestamp){
                        throw new \Exception("El documento ($IdDoc) ha sido modificado desde que se inicio el proceso de firma");
                    }

                    $doc->Firmado = base64_encode(file_get_contents($file->getPathname()));
                    $doc->save();
                }
            }
            $sevenZipService->deleteFolder($path);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Firma guardada correctamente'
        ]);
    }

    public function processToken(Request $request)
    {
        $user = Empleado::find(auth()->id());

        $meta = [
            "time" => time(),
            "uuid" => \Str::uuid()->toString(),
            "user_id" => $user->id,
            "origin" => $request->header('origin'),
        ];

        $customMeta = $request->meta?? [];
        foreach($customMeta as $key => $value) {
            $meta[$key] = $value;
        }

        // Guardar los documentos a firmar
        $dataDocs = [];
        $metaDocs = $request['meta.docs']?? [];
        foreach($metaDocs as $row) {
            $doc = null;
            $IdDoc = $row['IdDoc']?? null;

            if($IdDoc) {
                $doc = Doc::find($IdDoc);
            }else {
                $doc = Doc::firstWhere([
                    'TipoReporte' => $row['TipoReporte'],
                    'IdReporte' => $row['IdReporte'],
                ]);

                if(!$doc) {
                    $doc = Doc::create([
                        'TipoReporte' => $row['TipoReporte'],
                        'IdReporte' => $row['IdReporte'],
                        'Original' => $this->getContentsFromUrl($row['Source']),
                    ]);
                }
            }

            $dataDocs[] = [
                'IdDoc' => $doc->IdDoc,
                'UpdatedAt' => $doc->UpdatedAt->timestamp,
            ];
        }

        $meta['docs'] = $dataDocs;

        $bachtOperation = false;
        $bachtOperation = count($dataDocs) > 1;

        // un solo documento (PDF)
        $param = [
            "signatureFormat" => "PAdES",
            "signatureLevel" => "B",
            "signaturePackaging" => "enveloped",
            "documentToSign" => "_auto",
            "certificateFilter" => ".*",
            "webTsa" => "",
            "userTsa" => "",
            "passwordTsa" => "",
            "theme" => "claro",
            "visiblePosition" => true,
            "contactInfo" => "",
            "signatureReason" => "Soy el autor de este documento",
            "bachtOperation" => $bachtOperation,
            "oneByOne" => true,
            "signatureStyle" => 1,
            "imageToStamp" => "{$meta['origin']}/logo/app-128.png",
            "stampTextSize" => 14,
            "stampWordWrap" => 37,
            // "role" => $user->TipoEmpleado->Descripcion,
            "role" => "",
            "stampPage" => 1,
            "positionx" => 20,
            "positiony" => 20,
            "uploadDocumentSigned" => "_auto",
            "certificationSignature" => false,
            "token" => '_auto',
        ];


        $customParam = $request->param?? [];
        foreach($customParam as $key => $value) {
            $param[$key] = $value;
        }

        // dd($param);

        $token = JWTAuth::claims([
            'meta' => $meta,
            'param' => $param,
        ])->fromUser($user);

        return response()->json([
            'token' => $token,
        ]);
    }   

    public function processStart(Request $request)
    {
        $token = $request->token;
        $payload = JWTAuth::setToken($token)->getPayload();
        $userId = $payload['meta']->user_id;
        $user = User::find($userId);

        event(new SignatureProcess('signature.start', $user, $request->token));
        \Log::info("processStart", $request->all());
    }

    public function processOk(Request $request)
    {
        $token = $request->token;
        $payload = JWTAuth::setToken($token)->getPayload();
        $userId = $payload['meta']->user_id;
        $user = User::find($userId);

        event(new SignatureProcess('signature.ok', $user, $request->token));
        \Log::info("processOk", $request->all());
    }

    public function processCancel(Request $request)
    {
        $token = $request->token;
        $payload = JWTAuth::setToken($token)->getPayload();
        $userId = $payload['meta']->user_id;
        $user = User::find($userId);

        event(new SignatureProcess('signature.cancel', $user, $token));;
        \Log::info("processCancel", $request->all());
    }


    public function getContentsFromUrl(string $fileUrl)
    {
        $appUrl = config("app.url");
        $appHost = parse_url($appUrl, PHP_URL_HOST);
        $fileHost = parse_url($fileUrl, PHP_URL_HOST);
        
        if($fileHost === $appHost) {
            $dockerService = trim(config("app.docker_service"));
            $dockerService = $dockerService !== '' ? $dockerService : 'localhost';
            $filePath = parse_url($fileUrl, PHP_URL_PATH);
            $fileUrl = "http://{$dockerService}{$filePath}";
        }


        \Log::info("Sign doc stream from: {$fileUrl}");


        $contents = base64_encode(file_get_contents($fileUrl));
        // $client = new \GuzzleHttp\Client();
        // $response = $client->get($fileUrl);
        // $contents = base64_encode($response->getBody()->getContents());
        return $contents;
    }

    // TODO: only demo
    public function atenciones(Request $request)
    {
        // IdAtenciones: 780077,778005,778771
        $ids = explode(",", $request->get('IdAtencion'));

        $atenciones = Atencion::whereIn('IdAtencion', $ids)->get();

        if($atenciones->count()==1) {
            $atencion = $atenciones->first();
            $url = url("externa/reportes/{$atencion->IdAtencion}/formato");
            $pdfContent = file_get_contents($url);  // Obtener el contenido del PDF
            return response($pdfContent)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="atencion.pdf"');
        }else {
            // nombre del folder temporal
            $folder = implode(DIRECTORY_SEPARATOR, [storage_path(), 'app', 'firma', '_tmp', uniqid('batch_')]);

            // crear folder si no existe
            if (!file_exists($folder)) mkdir($folder, 0777, true);

            foreach($atenciones as $atencion)
            {
                $url = url("externa/reportes/{$atencion->IdAtencion}/formato");
                $fileName = "ATENCION_{$atencion->IdAtencion}.pdf";
                $fileContents = file_get_contents($url);  // Obtener el contenido del PDF

                $filePath = $folder.DIRECTORY_SEPARATOR.$fileName;
                file_put_contents($filePath, $fileContents);
            }

            $sourcePath = $folder;

            $outputPath = FirmaPeruService::SevenZip($sourcePath);

            // delete sourcePath
            Storage::deleteDirectory($sourcePath);

            return response()->download($outputPath)->deleteFileAfterSend(true);
        }
    }
}
