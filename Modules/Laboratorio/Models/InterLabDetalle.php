<?php

namespace Modules\Laboratorio\Models;

use Illuminate\Database\Eloquent\Model;

class InterLabDetalle extends Model
{
    public $table = 'InterLabDetalle';
    protected $dateFormat = 'd-m-Y H:i';

    protected $fillable = [
        'identificador',
        'cptCodigo',
        'cpt',
        'DNI',
        'FechaHoraResultado',
        'Grupo',
        'item',
        'itemResultado',
        'itemReferencia',
        'itemMetodo',
        'idEstado',
        'und',
        'Consultado',
    ];

    protected $casts = [
        'identificador' => 'integer',
        'Consultado' => 'boolean',
    ];

    public function getCodigoAttribute()
    {
        return implode('-', [trim($this->item), trim($this->und)]);
    }

    public function getItemResultadoAttribute($value)
    {
        return $value ? trim($value) : null;
    }
}
