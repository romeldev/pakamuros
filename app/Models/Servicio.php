<?php

namespace App\Models;

use App\SIGH\Models\Common\Cama;
use Illuminate\Database\Eloquent\Model;

class Servicio extends ModelSIGH
{
    public $timestamps = false;
    protected $table = 'Servicios';
    protected $primaryKey = 'IdServicio';

    protected $casts = [
        'IdTipoServicio' => 'integer',
        'Codigo' => 'string',
        'Servicios' => 'integer',
    ];


    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->Nombre,
                'IdTipoServicio' => $item->IdTipoServicio,
            ];
        });
    }

    public function especialidad()
    {
        return $this->hasOne(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad')->with('departamentoHospital');
    }
    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio','IdTipoServicio');
    }
    public function camas()
    {
        return $this->hasMany(Cama::class, 'IdServicioPropietario');
    }
}
