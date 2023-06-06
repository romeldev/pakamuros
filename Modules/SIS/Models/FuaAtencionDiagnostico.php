<?php

namespace Modules\SIS\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\DiagnosticoV;

class FuaAtencionDiagnostico extends ModelBase {

    protected $table = 'fua_atenciones_diagnosticos';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFuaAtencion',
        'CodigoDx',
        'NumeroDx',
        'TipoIE',
        'TipoDPR',
    ];

    protected $casts = [
        'IdFuaAtencion' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(DiagnosticoV::class, 'CodigoDx', 'codigoCIEsinPto')->withDefault();
    }
}
