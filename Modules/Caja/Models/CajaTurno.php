<?php

namespace Modules\Caja\Models;

use Illuminate\Database\Eloquent\Model;

class CajaTurno extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "CajaTurno";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdTurno";

    protected $casts = [
        'IdTurno' => 'integer',
        'Descripcion' => 'string',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdTurno,
                'text' => $row->Descripcion
            ];
        });
    }
}
