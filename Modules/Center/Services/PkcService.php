<?php

namespace Modules\Center\Services;

use Carbon\Carbon;
use Modules\Common\Models\Parametro;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\PendingRequest;

class PkcService
{
    protected $url;

    protected $oauthClient;

    protected $oauthClientToken;

    protected $requestedAt;

    public function loadConfig()
    {
        $params = Parametro::where('Tipo', 'PKCENTER')->get();

        $this->setUrl($params->firstWhere('Codigo', 'URL')->ValorTexto ?? null);
        $this->setOauthClient($params->firstWhere('Codigo', 'OAUTH_CLIENT_SERVER')->ValorTexto?? null);
        $this->setOauthClientToken($params->firstWhere('Codigo', 'OAUTH_CLIENT_SERVER_TOKEN')->ValorTexto?? null);
        $this->setRequestedAt($params->firstWhere('Codigo', 'REQUESTED_AT')->ValorTexto?? null);

        // $this->url = $params->firstWhere('Codigo', 'URL')->ValorTexto ?? null;
        // $this->oauthClient = $this->parseConfig($params->firstWhere('Codigo', 'OAUTH_CLIENT_SERVER')->ValorTexto?? null);
        // $this->oauthClientToken = $this->parseConfig($params->firstWhere('Codigo', 'OAUTH_CLIENT_SERVER_TOKEN')->ValorTexto?? null);
        // $this->requestedAt = $this->parseConfig($params->firstWhere('Codigo', 'REQUESTED_AT')->ValorTexto?? null);
    }


    public function setUrl($value)
    {
        $this->url = $value;
    }

    public function setOauthClient($value)
    {
        $this->oauthClient = json_decode($value);
    }

    public function setOauthClientToken($value)
    {
        $this->oauthClientToken = json_decode($value);
    }

    public function setRequestedAt($value)
    {
        $this->requestedAt = $value;
    }

    public function getOauthClient()
    {
        return $this->oauthClient;
    }

    public function tokenIsValid()
    {
        if($this->requestedAt && $this->oauthClientToken){
            $expiresAt = Carbon::createFromTimestamp($this->requestedAt)->addSeconds($this->oauthClientToken->expires_in);
            // $expiresAt = now()->addDays(-1); // suponiendo que expira en 2 dias
            $diff = Carbon::now()->diffInDays($expiresAt, false);
            return $diff > 1;
        }else {
            return false;
        }
    }

    public function getToken()
    {
        return $this->oauthClientToken? $this->oauthClientToken->access_token: null;
    }

    public function fetchToken()
    {
        $status = false;
        $code = null;
        $message = null;

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($this->url.'/oauth/token', (array) $this->oauthClient);
    
            $code = $response->status();
            $data = $response->json();
    
            if($code === 200) {
                $param = $this->saveParam('PKCENTER.REQUESTED_AT', now()->timestamp);
                $this->setRequestedAt($param->ValorTexto);
    
                $param = $this->saveParam('PKCENTER.OAUTH_CLIENT_SERVER_TOKEN', json_encode($response->json()));
                $this->setOauthClientToken($param->ValorTexto);
    
                $status = true;
                $message = 'Token actualizado';
            }else {
                $message = $data['message']?? 'Error desconocido';
            }
        } catch (\Exception $e) {
            $code = 'EXC';
            $message = $e->getMessage();
        }

        return (object)[
            'status' => $status,
            'code' => $code,
            'message' => $message,
        ];
    }

    public function parseConfig($value)
    {
        return json_decode($value, true);
    }

    public function http() : PendingRequest
    {
        return Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->getToken(),
        ])->baseUrl($this->url);
    }

    public function saveParam($key, $value)
    {
        $tipo = explode('.', $key)[0]?? null;
        $codigo = explode('.', $key)[1]?? null;

        $param = Parametro::firstWhere([
            'Tipo' => $tipo,
            'Codigo' => $codigo,
        ]);

        if($param===null) {
            $param = new Parametro([
                'IdParametro' => Parametro::max('IdParametro') + 1,
                'Tipo' => $tipo,
                'Codigo' => $codigo,
            ]);
        }

        $param->ValorTexto = $value;
        $param->save();
        return $param;
    }
}