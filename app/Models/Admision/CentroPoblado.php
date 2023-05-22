<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class CentroPoblado extends Model
{
    public $timestamps = false;
    protected $table = 'CentrosPoblados';
    protected $primaryKey = 'IdCentroPoblado';
    protected $connection = 'sqlsrv_sigh';



    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Nombre')->get()->transform(function ($item) {
            return [
                'value'  => $item->IdCentroPoblado,
                'text'   => $item->Nombre
            ];
        });
    }
}
