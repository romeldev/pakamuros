<?php

namespace App\SIGH\Models\Laboratorio;

use App\Models\ModelSIGH;

class Grupo extends ModelSIGH {

    protected $table = 'labGrupos';

    protected $primaryKey = 'idGrupo';

    protected $fillable = [
        'NombreGrupo',
        'SiglasGrupo',
        'idCargo',
    ];

    protected $casts = [
        'idCargo' => 'integer',
    ];

    public function getNombreGrupoAttribute()
    {
        return trim($this->attributes['NombreGrupo']);
    }

    public function setNombreGrupoAttribute($value)
    {
        $this->attributes['NombreGrupo'] = $value;
    }
}
