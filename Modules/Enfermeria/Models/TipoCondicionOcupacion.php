<?php

namespace Modules\Enfermeria\Models;

use Illuminate\Database\Eloquent\Model;

class TipoCondicionOcupacion extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "TiposCondicionOcupacion";
    protected $primaryKey = "IdCondicionOcupacion";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Descripcion"
    ];
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionOcupacion,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
