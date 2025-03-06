<?php

namespace Modules\Firma\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class FirmaPeruService
{
    public static function port()
    {
        return param('FIRMA.PORT', '48596');
    }

    public static function credentials()
    {
        return [
            'client_id' => param('FIRMA.CLIENT_ID'),
            'client_secret' => param('FIRMA.CLIENT_SECRET'),
            'token_url' => param('FIRMA.TOKEN_URL'),
        ];
    }

    public function fetchToken()
    {
        $credentials = self::credentials();
        $res = Http::asForm()->post($credentials['token_url'], [
            'client_id' => $credentials['client_id'],
            'client_secret' => $credentials['client_secret']
        ]);

        if($res->status() === 200) {
            $token = $res->body();
            return $token;
        }else {
            throw new \Exception("Error al obtener el token. HTTP Status: {$res->status()}");
        }
    }

    public function getToken()
    {
        $token = cache()->get('firma_peru_token');
        if(!$token) {
            $token = $this->fetchToken();
            $expiresAt = $this->getTokenExpiresAt($token);
            cache()->put('firma_peru_token', $token, $expiresAt);
        }
        return $token;
    }

    public function getTokenExpiresAt($token)
    {
        $parts = explode(".", $token);
        $header = json_decode(base64_decode($parts[0]), true);
        $payload = json_decode(base64_decode($parts[1]), true);
        $signature = $parts[2];
        $expiresAt = $payload['exp'];
        return new Carbon($expiresAt);
    }

    public static function token()
    {
        $service = new self();
        return $service->getToken();
    }


    public static function SevenZip($sourcePath)
    {
        $outputPath = $sourcePath . '.7z';

        $sourcePath = $sourcePath.DIRECTORY_SEPARATOR . '*'; // Incluye solo los archivos y carpetas dentro de 'pdf'

        $command = "7z a -t7z " . escapeshellarg($outputPath) . " " . escapeshellarg($sourcePath) . " -r";

        // Ejecuta el comando
        $output = null;
        $returnCode = null;
        exec($command, $output, $returnCode);

        // Verifica si el comando fue exitoso
        if ($returnCode === 0) {
            // echo "Archivo .7z creado exitosamente: $outputPath";
            return $outputPath;
        } else {
            // echo "Error al crear el archivo .7z. Código de error: $returnCode";
            // print_r($output); // Muestra la salida para diagnosticar problemas
            throw new \Exception("Error al crear el archivo .7z. Código de error: $returnCode");
        }
    }
}