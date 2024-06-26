<?php

namespace Modules\Interop\Models;

use App\Models\ModelBase;
use Laravel\Passport\ClientRepository;

class Interop extends ModelBase
{
    public $table = 'interops';

    protected $fillable = [
        'active',
        'oauth_client_id',

        'pkc_host',
        'pkc_client_id',
        'pkc_client_secret',
        'pkc_token_requested_at',
        'pkc_token_value',
        'pkc_token_expires_in',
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

    public function saveConfigPkc($request)
    {

        $changed = false;

        $this->pkc_host = $request->pkc_host;
        $this->pkc_client_id = $request->pkc_client_id;
        $this->pkc_client_secret = $request->pkc_client_secret;
        $this->save();

        dd($this->toArray());
    }

    public function saveData($request)
    {
        $this->pkcenter_host = $request->pkcenter_host;
        $this->client_id = $request->client_id;
        $this->client_secret = $request->client_secret;
        $this->active = $request->active===true;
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
