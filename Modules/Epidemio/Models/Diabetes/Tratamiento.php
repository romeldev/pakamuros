<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Tratamiento extends ModelBase
{
    protected $table        = "DiabetesTratamientos";
    protected $primaryKey   = "IdTratamiento";
    public $timestamps      = false;

    protected $fillable     = [
        'IdSeguimiento',
        'Evaluado',
        'Neuropatia',
        'NoProliferativa',
        'Proliferativa',
        'SinAmputacion',
        'ConAmputacion',
        'Hipoglicemia',
        'Nefropatia',
        'EnfIsquemica',
        'EnfCerebroVascular',
        'EnfArterial',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }
}
