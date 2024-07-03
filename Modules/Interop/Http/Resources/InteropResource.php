<?php

namespace Modules\Interop\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InteropResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'estab_token' => $this->estab_token,
            'pkc_host' => $this->pkc_host,
            'pkc_client_id' => $this->pkc_client_id,
            'pkc_client_secret' => $this->pkc_client_secret,
            'pkc_token_requested_at' => $this->pkc_token_requested_at,
            'pkc_token_value' => $this->pkc_token_value,
            'pkc_token_expires_in' => $this->pkc_token_expires_in,
            'pkc_has_config' => $this->hasConfigPkc(),
        ];
    }
}
