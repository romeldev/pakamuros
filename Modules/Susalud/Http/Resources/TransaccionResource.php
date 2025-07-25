<?php

namespace Modules\Susalud\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransaccionResource extends JsonResource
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
            'id' => $this->ID,
            'reqCode' => $this->REQ_CODE,
            'reqBean' => $this->REQ_BEAN,
            'reqXml' => $this->REQ_XML,
            'resCode' => $this->RES_CODE,
            'resBean' => $this->RES_BEAN,
            'resXml' => $this->RES_XML,
            'error' => $this->ERROR,
            'attemptAt' => $this->ATTEMPT_AT,
            'createdAt' => $this->CREATED_AT,
            'updatedAt' => $this->UPDATED_AT,
            'correlativo' => $this->correlative,
        ];
    }
}
