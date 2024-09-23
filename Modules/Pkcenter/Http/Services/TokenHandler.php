<?php

namespace Modules\Pkcenter\Http\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Parametro;

class TokenHandler
{
    public function getAccessToken()
    {
        $token = json_decode(param('PKCENTER.OAUTH_CLIENT_SERVER_TOKEN'), true);
        $accessToken = $token['access_token']?? null;

        if($accessToken) {
            // verifica si el token ha expirado
            $requestedAt = Carbon::createFromTimestamp($token['requested_at']);
            $expiresAt = $requestedAt->clone()->addSeconds($token['expires_in']);
            // $now = Carbon::parse('2025-08-24 08:37:16');
            $now = now();
            $diffDays = $now->diffInDays($expiresAt, false);

            if($diffDays < 1) {
                $token = $this->requestToken();
                $this->saveToken($token);
                return $token['access_token'];
            }else {
                return $accessToken;
            }
        }else {
            $token = $this->requestToken();
            $this->saveToken($token);
            return $token['access_token'];
        }
    }

    public function requestToken()
    {
        $url = param('PKCENTER.URL');
        $client = json_decode(param('PKCENTER.OAUTH_CLIENT_SERVER'), true);
        
        if(!$url) throw new \Exception("Error: no se ha configurado la URL del PKC");

        $response = Http::withHeaders([
            'Accept' => 'application/json'
        ])->post($url.'/oauth/token', [
            'grant_type' => $client['grant_type']?? null,
            'client_id' => $client['client_id']?? null,
            'client_secret' => $client['client_secret']?? null,
            'scope' => $client['scope']?? null,
        ]);
        
        $success = $response->successful();
        $status = $response->status();

        if($success) {
            $data = $response->json();
            $accessToken = $data['access_token']?? null;
            if(!$accessToken) throw new \Exception("Error: no se pudo obtener el token de la respuesta PKC");
            $data['requested_at'] = (int) now()->format('U');
            return $data;
        }else {
            throw new \Exception("Error: HTTP: {$status} al solicitar token PKC");
        }
    }

    public function saveToken($value)
    {
        $parametro = Parametro::where(['Tipo' => 'PKCENTER', 'Codigo' => 'OAUTH_CLIENT_SERVER_TOKEN'])->first();
        if(!$parametro){
            $parametro = new Parametro([
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1,
                'Tipo' => 'PKCENTER',
                'Codigo' => 'OAUTH_CLIENT_SERVER_TOKEN',
            ]);
        }

        $parametro->ValorTexto = json_encode($value);
        $parametro->Manual = false;
        $parametro->save();
    }
}