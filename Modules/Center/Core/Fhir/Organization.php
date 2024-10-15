<?php

namespace Modules\Center\Core\Fhir;

use Modules\Common\Models\Establecimiento;

class Organization
{
    protected Establecimiento $entity;

    protected array $resource;

    public function __construct()
    {
        $this->resource = [];
        $this->entity = new Establecimiento();
    }

    public function setEntity(Establecimiento $entity)
    {
        $this->entity = $entity;
    }

    public function getFhirId() : string
    {
        if($this->entity->Codigo == null) return '';

        return str_pad($this->entity->Codigo, 8, '0', STR_PAD_LEFT);
    }
}
