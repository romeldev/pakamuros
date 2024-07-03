<?php

namespace Modules\Interop\Models;

use App\Models\ModelBase;
use Illuminate\Support\Facades\Http;
use Laravel\Passport\ClientRepository;

class Interop extends ModelBase
{
    public $table = 'interops';

    protected $fillable = [
        'estab_token',
        'pkc_host',
        'pkc_client_id',
        'pkc_client_secret',
        'pkc_token_requested_at',
        'pkc_token_value',
        'pkc_token_expires_in',
        'pkc_has_config',
    ];

    protected $casts = [
        'active' => 'boolean',
        'pkc_token_requested_at' => 'datetime',
        'pkc_token_expires_in' => 'integer',
    ];

    public function oauthClient()
    {
        return $this->belongsTo(Client::class, 'oauth_client_id');
    }

    public function hasConfigPkc()
    {
        return trim($this->pkc_host) !== ''
            && trim($this->pkc_client_id) !== ''
            && trim($this->pkc_client_secret) !== '';
    }

    public function saveTokenEstab($request)
    {
        $this->estab_token = $request->estab_token;
        $this->save();
        return $this;
    }

    public function saveConfigPkc($request)
    {
        $changed = false;

        if ($this->pkc_host !== $request->pkc_host) {
            $this->pkc_host = $request->pkc_host;
            $changed = true;
        }

        if ($this->pkc_client_id !== $request->pkc_client_id) {
            $this->pkc_client_id = $request->pkc_client_id;
            $changed = true;
        }
    
        if ($this->pkc_client_secret !== $request->pkc_client_secret) {
            $this->pkc_client_secret = $request->pkc_client_secret;
            $changed = true;
        }

        if($changed){
            $this->pkc_token_requested_at = null;
            $this->pkc_token_value = null;
            $this->pkc_token_expires_in = null;
            $this->save();
        }

        return $this;
    }

    public function generateToken()
    {
        if($this->hasConfigPkc()){

            $res = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($this->pkc_host.'/oauth/token', [
                'grant_type' => 'client_credentials',
                'client_id' => $this->pkc_client_id,
                'client_secret' => $this->pkc_client_secret,
            ]);

            $codigoHttp = $res->status();

            if($codigoHttp===200){
                $data = $res->json();
                $this->pkc_token_requested_at = now();
                $this->pkc_token_value = $data['access_token'];
                $this->pkc_token_expires_in = $data['expires_in'];
                $this->save();

                return [
                    'status' => true,
                    'message' => 'Token solicitado correctamente',
                    'data' => $this,
                ];
            }else {
                return [
                    'status' => false,
                    'message' => 'Error al solicitar token codigo['.$codigoHttp.']',
                ];
            }
        }else {
            return [
                'status' => false,
                'message' => 'No se ha configurado los parametros PKC'
            ];
        }
    }

    public function saveData($request)
    {
        $this->pkcenter_host = $request->pkcenter_host;
        $this->client_id = $request->client_id;
        $this->client_secret = $request->client_secret;
        $this->save();

        if($this->oauth_client_id===null){
            $this->generateOauthClient();
        }
        
        return $this;
    }

    public function generateOauthClient()
    {
        $clientName = 'Pakamuros Grant Client';

        $clienteRepository = new ClientRepository();
        $oauthClient = $clienteRepository->create(
            null, // user_id (opcional, puedes dejarlo como null)
            $clientName, // nombre del cliente
            '', // URL de redirección (opcional)
        );

        $this->oauth_client_id = $oauthClient->id;
        $this->save();
    }
}
