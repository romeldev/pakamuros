<?php

namespace Modules\Enfermeria\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoCama extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "EstadosCama";
    protected $primaryKey = "IdEstadoCama";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Descripcion"
    ];
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstadoCama,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
