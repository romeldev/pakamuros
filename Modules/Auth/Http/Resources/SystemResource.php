<?php

namespace Modules\Auth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SystemResource extends JsonResource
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
            'Config' => $this->getConfig(),
            'Maestras' => $this->getMaestras(),
        ];
    }

    public function getConfig()
    {
        return \App\System::config();
    }

    public function getMaestras()
    {
        return \Modules\Repo\Models\Repo::maestras();
    }
}
