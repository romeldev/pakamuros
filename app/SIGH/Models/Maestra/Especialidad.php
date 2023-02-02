<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\MedicoEspecialidad;

class Especialidad extends ModelSIGH {

    protected $table = 'Especialidades';
    protected $primaryKey = 'IdEspecialidad';

    protected $fillable = [
        'Nombre',
        'IdDepartamento',
        'TiempoPromedioAtencion',
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEspecialidad,
                'text'  => $item->Nombre,
            ];
        });
    }

    public function medicos()
    {
        return $this->hasManyThrough(Medico::class, MedicoEspecialidad::class, 'IdEspecialidad', 'IdMedico', 'IdEspecialidad', 'IdMedico');
    }
}
