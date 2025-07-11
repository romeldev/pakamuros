<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

// Tabla 01. Inputs de codigo y descripcion de paquete
class EscalaCampoDetalle extends ModelBase
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'EnfEscalaCampoDetalle';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdEscalaCampoDetalle';

    public $timestamps = false;
    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdEscalaCampoDetalle',
        'IdCampo',
        'IdValorCampo'
    ];

    protected $casts = [
        'IdEscalaAtencion' => 'integer',
        'IdCampo' => 'integer',
        'IdValorCampo' => 'integer',
    ];

    public function detalleAtencion()
    {
        return $this->belongsTo(EscalaAtencionDetalle::class, 'IdEscalaAtencionDetalle', 'IdEscalaAtencionDetalle');
    }

    public function campo()
    {
        return $this->belongsTo(CampoSubEscala::class, 'IdCampo');
    }

    public function valorCampo()
    {
        return $this->belongsTo(ValorCampo::class, 'IdValorCampo');
    }
}
