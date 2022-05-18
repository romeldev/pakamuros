<?php

namespace Modules\BancoSangre\Models;

use App\Models\Facturacion\Empleado;
use App\User;

class Especialista extends User
{


    public function getFullNameAttribute()
    {
        return strtoupper($this->ApellidoPaterno . " " . $this->ApellidoMaterno . " " . rtrim(ltrim($this->Nombres)));
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEmpleado,
                'text'  => $item->FullName
            ];
        });
    }
}
