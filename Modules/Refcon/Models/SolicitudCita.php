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
        'FechaVenceSeguro',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',

        'IdSiaSis' => 'integer',
        'IdFinanciador' => 'integer',
        'IdTipoSeguro' => 'integer',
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
        return $this->belongsTo(Financiador::class, 'IdFinanciador', 'IdFinanciador')->withDefault();
    }

    public function tipoSeguro()
    {
        return $this->belongsTo(TipoSeguro::class, 'IdTipoSeguro', 'IdTipoSeguro')->withDefault();
    }
}

