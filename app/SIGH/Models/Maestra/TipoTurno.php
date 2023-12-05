<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoTurno extends ModelSIGH {
    protected $table = 'RefConTurnosUPS';    
    protected $primaryKey = 'IdTurno';
    
    protected $fillable = [
        'IdTurno',
        'codTurno',
        'Turno',
    ];

    protected $casts = [
        'IdTurno' => 'integer',        
    ];
    
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTurno,
                'text'  => $item->Turno
            ];
        });
    }

    public function getIdTipoTurnoAttribute()
    {
        return $this->IdTurno;
    }



}
