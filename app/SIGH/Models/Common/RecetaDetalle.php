<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\RecetaDosis;
use App\SIGH\Models\Maestra\RecetaEstadoDetalle;
use App\SIGH\Models\Maestra\RecetaVia;
use Awobaz\Compoships\Compoships;

class RecetaDetalle extends ModelSIGH {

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

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'idReceta', 'idReceta');
    }

    // DEV: No working with eager loader
    public function item()
    {
        if($this->receta->IdPuntoCarga==5) {
            // return $this->belongsTo(CatalogoBienInsumo::class, 'idItem', 'IdProducto');
            return $this->itemFarm();
        }else {
            return $this->itemServ();
            // return $this->belongsTo(CatalogoServicio::class, 'idItem', 'IdProducto');
        }
    }

    public function itemServ()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idItem', 'IdProducto')->withDefault();
    }

    public function itemFarm()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idItem', 'IdProducto')->withDefault();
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

    public function detalleItem(){
        return $this->hasOne(RecetaDetalleItem::class, ['idReceta', 'idItem'], ['idReceta', 'idItem']);
    }
}
