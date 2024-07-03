<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuenteFinanciamiento extends Model
{
    public $timestamps = false;
    protected $table = 'FuentesFinanciamiento';
    protected $primaryKey = 'IdFuenteFinanciamiento';
    protected $connection = 'sqlsrv_sigh';

    protected $casts = [
        'IdTipoFinanciamiento' => 'integer',
        'EsUsadoEnCaja' => 'boolean',
    ];


    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBY('Descripcion')->get()->transform(function ($item) {
            return [
                'value'           => $item->IdFuenteFinanciamiento,
                'text'            => $item->Descripcion,
            ];
        });
    }

    public function scopeIsActivo($builder)
    {
        return $builder->where('esActivo', 1);
    }

    public function TipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function Atenciones()
    {
        return $this->hasMany(Atencion::class, 'IdFuenteFinanciamiento', 'idFuenteFinanciamiento');
    }
}
