<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class SolicitudDiagnostico extends ModelBase {

    protected $table = 'RefSolicitudesDiagnosticos';

    protected $primaryKey = 'IdSolicitudDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'Codigo',
        'IdTipoDx',
        'NumeroDx',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'IdTipoDx' => 'integer',
        'NumeroDx' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->hasOne(CatalogoDiagnostico::class, 'CodigoSinPto', 'Codigo')->withDefault();
    }

    public function TipoDx()
    {
        return $this->belongsTo(TipoDx::class, 'IdTipoDx', 'IdTipoDx')->withDefault();
    }
}

