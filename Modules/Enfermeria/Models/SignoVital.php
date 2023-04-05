<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class SignoVital extends ModelBase {

    protected $table = 'enf_signos_vitales';

    protected $primaryKey = 'IdSignoVital';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'Presion',
        'Temp',
        'Peso',
        'Talla',
        'Pulso',
        'Sato2',
        'Fc',
        'Fr',
        'IdUsuario',
        'Fecha',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdUsuario' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
}
