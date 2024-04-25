<?php

namespace Modules\Firma\Http\Controllers;

use App\Core\Pktool;
use App\SIGH\Models\Common\Empleado;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Firma\Events\FirmaErrorEvent;
use Modules\Firma\Events\FirmaSuccessEvent;
use Modules\Firma\Http\Requests\OrdenFirmarRequest;
use Modules\Firma\Models\Config;
use Modules\Firma\Models\Documento;
use Modules\Firma\Models\Signature;

class ApiFirmaController extends Controller
{
    // Genera una orden de firmado
    public function ordenFirmar(OrdenFirmarRequest $request)
    {

        $meta = $request->all();
        $meta['token'] = \Str::random(32);

        $signature = new Signature();
        $signature->setConfig($request->config);
        $signature->setMeta($meta);
        $config = $signature->config();

        return response()->json([
            'dataJson' => $config,
            'data' => Signature::enconde($config),
        ]);
    }

    public function bajar(Request $request, $token)
    {
        $decodedToken =  Signature::decodeToken($token);
        $firma = $decodedToken->get('meta');

        # Firma simple
        if($firma->config->firmamasiva===false){
            $doc = Documento::find($firma->docs[0]);
            return $doc->content('inline');
        }

        # Firma multiple
        if($firma->config->firmamasiva===true){
            $path = Signature::generateZip($firma);
            return response()->download($path,  basename($path))->deleteFileAfterSend(true);
        }
    }

    public function subir(Request $request, $token)
    {
        $response = [
            'headers' => $request->header(),
            'body' => $request->all(),
        ];

        $decodedToken =  Signature::decodeToken($token);
        $firma = $decodedToken->get('meta');

        $file = $request->file('file');

        if($firma->config->firmamasiva===false) { // Firma Simple
            $doc = Documento::find($firma->docs[0]);
            $doc->FechaActualizacion = now();
            $doc->Firmado = base64_encode($file->get());
            $doc->save();
            //TODO: Evento de firma exitosa

            event(new FirmaSuccessEvent($firma->user_id, $response));
            return response()->json(['message' => 'recibido!']);
        }
        
        if($firma->config->firmamasiva===true) { // Firma Masiva

            $pathZip = storage_path( path('app', 'firma', 'tmp', 'firmado_'.uniqid().'.7z') );
            file_put_contents($pathZip, $file->get());
            $pathFolder = str_replace('.7z', '', $pathZip);

            Pktool::exec([
                'action' => 'sevenunzipped',
                'input' => $pathZip,
                'output' => $pathFolder,
            ]);

            $files = scandir($pathFolder);
            foreach ($files as $file) {
                if ($file == '.' || $file == '..') continue;

                //verificar que sea un pdf
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                if($ext=='pdf'){
                    $path = path($pathFolder, $file);

                    $name = pathinfo($path, PATHINFO_FILENAME);

                    $nameParts = explode('_', $name);

                    $IdDocumento = $nameParts[1];

                    $documento = Documento::find($IdDocumento);

                    if($documento) {
                        $documento->FechaActualizacion = now();
                        $documento->Firmado = base64_encode(file_get_contents($path));
                        $documento->save();
                    }
                }
            }
            Signature::removeFile($pathZip);
            Signature::removeFolder($pathFolder);

            event(new FirmaSuccessEvent($firma->user_id, $response));
            return response()->json(['message' => 'recibido!']);
        }
    }

    public function error(Request $request, $token)
    {
        $decodedToken =  Signature::decodeToken($token);
        $firma = $decodedToken->get('meta');

        $response = [
            'headers' => $request->header(),
            'body' => $request->all(),
        ];

        event(new FirmaErrorEvent($firma->user_id, $response));
        return response()->json(['message' => 'recibido!']);
    }
}
