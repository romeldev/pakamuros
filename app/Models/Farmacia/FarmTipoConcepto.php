<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;
use Modules\Farmacia\Models\RelMod;

class FarmTipoConcepto extends Model
{
    protected $primaryKey   = "idTipoConcepto";
    protected $connection   = "sqlsrv_sigh";
    protected $table        = 'farmTipoConceptos';
    public $incrementing = false;

    protected $fillable = [
        'codigoMINSA',
        'Concepto',
        'AplicaUtilidades',
    ];

    protected $casts = [
        'idTipoConcepto' => 'integer',
        'AplicaUtilidades' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Concepto')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoConcepto,
                'text'  => $item->Concepto
            ];
        });
    }

    public function relMod(){
        return $this->hasOne(RelMod::class, 'ConceptoCodigo', 'codigoMINSA');
    }

    public function documentoOrigen(){
        return $this->hasOne(TipoDocumento::class, 'NiDocumentoOrigenId', 'idTipoConcepto')->withDefault();
    }
}
