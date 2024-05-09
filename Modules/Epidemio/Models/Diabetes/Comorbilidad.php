<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Comorbilidad extends ModelBase
{
    protected $table        = "DiabetesComorbilidades";
    protected $primaryKey   = "IdComorbilidad";
    public $timestamps      = false;

    protected $fillable     = [
        'IdSeguimiento',
        'HipertensionArt',
        'Obesidad',
        'Displidemia',
        'Anemia',
        'HigadoGraso',
        'EnfTiroidea',
        'Tuberculosis',
        'Tabaquismo',
        'Cancer',
        'OtroCancer',
        'Otros',
        'OtraComorbilidad',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }
}
