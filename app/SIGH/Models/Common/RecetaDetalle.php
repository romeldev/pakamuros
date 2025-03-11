<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\RecetaEstadoDetalle;
use Awobaz\Compoships\Compoships;
use Modules\Common\Models\UnidadMedidaDosis;

class RecetaDetalle extends ModelSIGH {

    use Compoships;

    protected $table = 'SIGH.dbo.RecetaDetalle';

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

        // (new)
        'IdFrecuencia',
        'DosisUnitaria',
        'UnidadMedida',
        'DosisUnidad',
        'IdUnidadMedidaDoisis',
    ];

    protected $casts = [
        'idReceta' => 'integer',
        'idItem' => 'integer',
        'idDosisRecetada' => 'integer',
        'idEstadoDetalle' => 'integer',
        'IdViaAdministracion' => 'integer',
        'idDiagnostico' => 'integer',
        // (new)
        'IdFrecuencia' => 'integer',
        'CantidadPedida' => 'integer',
        'Precio' => 'float',
        'Total' => 'float',
        'IdUnidadMedidaDoisis' => 'integer',
    ];

    public function getIdEstadoAttribute()
    {
        return $this->idEstadoDetalle;
    }

    public function setIdEstadoAttribute($value)
    {
        return $this->attributes['idEstadoDetalle'] = $value;
    }

    public function estado()
    {
        return $this->belongsTo(RecetaEstadoDetalle::class, 'idEstadoDetalle', 'idEstadoDetalle')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico')->withDefault();
    }
    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idItem', 'IdProducto')->withDefault();
    }

    public function unidadMedidaDosis()
    {
        return $this->belongsTo(UnidadMedidaDosis::class, 'IdUnidadMedidaDoisis', 'Id');
    }
}
