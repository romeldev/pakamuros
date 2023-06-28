<?php

namespace Modules\SIS\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoServicio;

class FuaAtencionProcedimiento extends ModelBase {

    protected $table = 'fua_atenciones_procedimientos';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFuaAtencion',
        'Codigo',
        'CantidadPrescrita',
        'CantidadEjecutada',
        'PrecioUnitario',
        'NumeroDx',
        'CodigoDx',

        // (new)
        'CodigoCPMS', //obligatorio
        'Resultado',
        'IdTipoDocProf',
        'NroDocProf',
    ];

    protected $casts = [
        'IdFuaAtencion' => 'integer',
    ];

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'Codigo', 'Codigo')->withDefault();
    }

    public function getTramaAttribute()
    {
        $data = [
            $this->IdFuaAtencion,
            $this->Codigo,
            $this->CodigoCPMS,
            $this->NumeroDx,
            $this->CantidadPrescrita,
            $this->CantidadEjecutada,
            $this->Resultado,
            $this->IdTipoDocProf,
            $this->NroDocProf,
            null
        ];

        return implode('|', $data);
    }
}
