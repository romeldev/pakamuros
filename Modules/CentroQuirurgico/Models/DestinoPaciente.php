<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class DestinoPaciente extends ModelBase
{
    protected $table = 'cqx_destinos_paciente';

    public $primaryKey = 'IdDestinoPaciente';
    
    public $timestamps = false;
    
    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdDestinoPaciente,
                'text' =>  $row->Descripcion
            ];
        });
    }
}
