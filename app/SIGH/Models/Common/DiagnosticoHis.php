<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class DiagnosticoHis extends ModelBase {

    protected $table = 'his_diagnosticos';

    protected $primaryKey = 'id';

    protected $fillable = [
        'Codigo',
        'EdadMinDias',
        'EdadMaxDias',
        'IdTipoSexo',
        'descgenero',
        'fgcronico',
        'descciex',
        'minedad',
        'maxedad',
        'idsexo',
        'lab5',
        'clase1',
        'idciex',
        'fgciex',
        'lab3',
        'lab4',
        'lab1',
        'fgtipdiag',
        'lab2',
    ];

    protected $casts = [
        'IdTipoSexo' => 'integer',
    ];


    public function diagnostico()
    {
        return $this->hasOne(Diagnostico::class, 'CodigoCIE10', 'Codigo');
    }
}
