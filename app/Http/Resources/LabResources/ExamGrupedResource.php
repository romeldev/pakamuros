<?php

namespace App\Http\Resources\LabResources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamGrupedResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public $preserveKeys = true;

    public function toArray($request)
    {
        return $this->map(function ($item) {
            return new ExamResource($item);
        });
    }
}
