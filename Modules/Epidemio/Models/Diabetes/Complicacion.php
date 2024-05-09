<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Complicacion extends ModelBase
{
    protected $table        = "DiabetesComplicaciones";
    protected $primaryKey   = "IdComplicacion";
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
