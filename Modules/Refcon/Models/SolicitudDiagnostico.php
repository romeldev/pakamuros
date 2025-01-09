<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use Modules\Refcon\Models\Maestro\Diagnostico;
use Modules\Refcon\Models\Maestro\TipoDx;

class SolicitudDiagnostico extends ModelBase {

    protected $table = 'RefSolicitudesDiagnosticos';

    protected $primaryKey = 'IdSolicitudDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'Codigo',
        'CodigoTipoDx',
        'NumeroDx',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'NumeroDx' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->hasOne(Diagnostico::class, 'CodigoSinPto', 'Codigo')->withDefault();
    }

    public function TipoDx()
    {
        return $this->belongsTo(TipoDx::class, 'CodigoTipoDx', 'Codigo')->withDefault();
    }
}

