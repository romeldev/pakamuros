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
            'pkcenter_host' => $this->pkcenter_host,
            'client_id' => $this->client_id,
            'client_secret' => $this->client_secret,
            'oauth_client_id' => $this->oauth_client_id,
            'active' => $this->active,
        ];
    }
}
