<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class SolicitudCita extends ModelBase {

    protected $table = 'RefSolicitudesCitas';

    protected $primaryKey = 'IdSolicitudCita';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'ResumenAnamnesis',
        'ResumenExamenFisico',
        'Temperatura',
        'Peso',
        'Talla',
        'Presion',
        'FrecuenciaCardiaca',
        'FrecuenciaRespiratoria',

        'IdSiaSis',
        'IdFinanciador',
        'IdTipoSeguro',
        'NroSeguro',
        'FechaVencimiento',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',

        'IdSiaSis' => 'integer',
        'IdFinanciador' => 'integer',
        'IdTipoSeguro' => 'integer',
        'FechaVencimiento' => 'datetime',
    ];

    public function getPresionSistolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[0] ?? null;
    }

    public function getPresionDiastolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[1] ?? null;
    }
}

