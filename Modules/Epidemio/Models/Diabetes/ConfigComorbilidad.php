<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Servicio;

class ConfigComorbilidad extends ModelBase
{
    protected $table        = "DiabetesConfigComorbilidades";
    public $timestamps      = false;

    protected $fillable     = [
        'Parametro',
        'Codigo'
    ];

    protected $casts = [
        'Codigo' => 'array'
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'Codigo', 'Codigo');
    }
}
