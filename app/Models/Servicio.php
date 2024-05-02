<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    public $timestamps = false;
    protected $table = 'Servicios';
    protected $primaryKey = 'IdServicio';
    protected $connection = 'sqlsrv_sigh';

    protected $casts = [
        'IdTipoServicio' => 'integer',
        'Codigo' => 'string',

        'CondicionMaterna' => 'integer',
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
}
