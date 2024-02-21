<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class EstadoPreventa extends ModelSIGH
{
    protected $primaryKey   = "idEstadoPreventa";
    protected $table = 'farmEstadosPreventa';

    const ANULADO = 0;
    const DOC_PENDIENTE = 1;
    const DOC_EMITIDO = 2;

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Estado')->get()->transform(function ($item) {
            return [
                'value' => $item->idEstadoPreventa,
                'text'  => $item->Estado
            ];
        });
    }

    public function getColorAttribute()
    {
        switch ($this->idEstadoPreventa) {
            case self::ANULADO:
                return 'danger';
            case self::DOC_PENDIENTE:
                return 'warning';
            case self::DOC_EMITIDO:
                return 'success';
            default:
                return 'info';
        }
    }
}
