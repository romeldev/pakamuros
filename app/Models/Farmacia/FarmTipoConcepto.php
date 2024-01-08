<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;

class FarmTipoConcepto extends Model
{
    protected $primaryKey   = "idTipoConcepto";
    protected $connection   = "sqlsrv_sigh";
    protected $table        = 'farmTipoConceptos';
    public $incrementing = false;

    protected $casts = [
        'idTipoConcepto' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoConcepto,
                'text'  => $item->Concepto
            ];
        });
    }
}
