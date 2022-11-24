<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\OrdenDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;

class VisitaDiagnostico extends ModelBase {

    protected $table = 'visita_diagnosticos';

    protected $primaryKey = 'IdVisitaDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'IdVisitaMedica',
        'IdDiagnostico',
        'IdSubClasificacionDx',
        'IdOrdenDx',
        'IdClasificacionDx',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdClasificacionDx' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
        'idordenDx' => 'integer',
        'IdVisitaMedica' => 'integer',
    ];


    public function visitaMedica()
    {
        return $this->belongsTo(VisitaMedica::class, 'IdVisitaMedica', 'IdVisitaMedica')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubClasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function ordenDx()
    {
        return $this->belongsTo(OrdenDx::class, 'IdOrdenDx', 'IdOrdenDx')->withDefault();
    }
}
