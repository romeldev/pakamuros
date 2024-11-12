<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Servicio;

class ConfigLab extends ModelBase
{
    protected $table        = "DiabetesConfigLab";
    public $timestamps      = false;

    protected $fillable     = [
        'Parametro',
        'Codigo'
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'Codigo', 'Codigo');
    }
}
