<?php

namespace Modules\Enfermeria\Models;

use Illuminate\Database\Eloquent\Model;

class TipoCama extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "TiposCama";
    protected $primaryKey = "IdTipoCama";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Descripcion"
    ];
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoCama,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
