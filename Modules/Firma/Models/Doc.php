<?php

namespace Modules\Firma\Models;

use Modules\Firma\Traits\Uuid;

class Doc extends BaseModel
{
    use Uuid;

    protected $table = 'Docs';

    protected $primaryKey = 'IdDoc';

    const HISTORIA_CE = 'HISTORIA_CE';

    const RECETA_MEDICAMENTOS     = 'RECETA_MEDICAMENTOS';
    const RECETA_INDICACIONES     = 'RECETA_INDICACIONES';
    const CONTRAREFERENCIA        = 'CONTRAREFERENCIA';
    const REFERENCIA              = 'REFERENCIA';
    const SOLICITUD_SOP           = 'SOLICITUD_SOP';
    const SOLICITUD_HOSP          = 'SOLICITUD_HOSP';

    const SOLICITUD_ANATO         = 'SOLICITUD_ANATO';
    const INFORME_ANATO           = 'INFORME_ANATO';
    const REPORTE_TOPICO          = 'REPORTE_TOPICO';

    const HOJA_HIS                = 'HOJA_HIS';
    const INFORME_PROCEDIMIENTO   = 'INFORME_PROCEDIMIENTO';

    protected $fillable = [
        'TipoReporte',
        'IdReporte',
        'Original',
        'Firmado',
        'Config',
    ];

    protected $casts = [
        'TipoReporte' => 'string',
        'IdReporte' => 'string',
        'Original' => 'string',
        'Firmado' => 'string',
        'Config' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($doc) {
            $doc->IdDoc = strtoupper(\Str::uuid()->toString());
        });
    }

    public function inline()
    {
        $contents = null;
        if($this->Firmado){
            $contents = base64_decode($this->Firmado);
        }else if($this->Original) {
            $contents = base64_decode($this->Original);
        }

        if($contents) {
            return response($contents)->header('Content-Type', 'application/pdf');
        }else {
            return response('El documento no existe', 404);
        }
    }
}
