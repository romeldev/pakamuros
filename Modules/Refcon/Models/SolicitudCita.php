<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use Modules\Refcon\Models\Maestro\Financiador;
use Modules\Refcon\Models\Maestro\Seguro;

class SolicitudCita extends ModelBase {

    protected $table = 'RefSolicitudesCitas';

    protected $primaryKey = 'IdSolicitudCita';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'IdSiaSis',
        'CodigoFinanciador',
        'CodigoSeguro',
        'NroSeguro',
        'FechaVenceSeguro',
        'ResumenAnamnesis',
        'ResumenExamenFisico',
        'Temperatura',
        'Peso',
        'Talla',
        'Presion',
        'FrecuenciaCardiaca',
        'FrecuenciaRespiratoria',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'FechaVenceSeguro' => 'datetime',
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

    public function financiador()
    {
        return $this->belongsTo(Financiador::class, 'CodigoFinanciador', 'Codigo')->withDefault();
    }

    public function seguro()
    {
        // TODO: foreign key composable (CodigoFinanciador + CodigoSeguro)
        return $this->belongsTo(Seguro::class, 'CodigoSeguro', 'Codigo')->withDefault();
    }
}

