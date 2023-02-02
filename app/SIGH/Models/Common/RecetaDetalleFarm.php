<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Maestra\RecetaDosis;
use App\SIGH\Models\Maestra\RecetaEstadoDetalle;
use App\SIGH\Models\Maestra\RecetaVia;
use Awobaz\Compoships\Compoships;

class RecetaDetalleFarm extends ModelSIGH {

    use Compoships;
    
    protected $table = 'RecetaDetalle';

    protected $primaryKey = null;

    public $incrementing = false;

    const ESTADO_ANULADO = 0;	//Anulado por Médico
    const ESTADO_RECETADO = 1;	//Recetado
    const ESTADO_DESPACHADO = 2;	//Despachado
    const ESTADO_DOSIS = 3;	//En Dosis al Paciente
    const ESTADO_CONCLUIDO = 4;	//Concluido

    protected $fillable = [
        'idReceta',     //PK
        'idItem',       //PK
        'CantidadPedida',
        'Precio',
        'Total',
        'SaldoEnRegistroReceta',
        'SaldoEnDespachoReceta',
        'CantidadDespachada',
        'idDosisRecetada',
        'idEstadoDetalle',
        'MotivoAnulacionMedico',
        'observaciones',
        'IdViaAdministracion',
        'idDiagnostico',
    ];

    protected $casts = [
        'idReceta' => 'integer',
        'idItem' => 'integer',
        'idDosisRecetada' => 'integer',
        'idEstadoDetalle' => 'integer',
        'IdViaAdministracion' => 'integer',
        'idDiagnostico' => 'integer',
    ];

    public function getFrecuenciaAttribute()
    {
        return $this->observaciones;
    }

    public function setFrecuenciaAttribute($value)
    {
        return $this->attributes['observaciones'] = $value;
    }

    public function recetaM()
    {
        return $this->belongsTo(Receta::class, 'idReceta', 'idReceta');
    }

    public function item()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idItem', 'IdProducto');
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function via()
    {
        return $this->belongsTo(RecetaVia::class, 'IdViaAdministracion', 'IdViaAdministracion')->withDefault();
    }

    public function dosis()
    {
        return $this->belongsTo(RecetaDosis::class, 'idDosisRecetada', 'idDosis')->withDefault();
    }

    public function estadoDetalle()
    {
        return $this->belongsTo(RecetaEstadoDetalle::class, 'idEstadoDetalle', 'idEstadoDetalle')->withDefault();
    }
}
