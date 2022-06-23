<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    public $timestamps = false;
    protected $table = 'Departamentos';
    protected $primaryKey = 'IdDepartamento';
    protected $connection = 'sqlsrv_sigh';



    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdDepartamento,
                'text'   => $item->Nombre,
                'idReniec'   => $item->idReniec,
            ];
        });
    }
}
