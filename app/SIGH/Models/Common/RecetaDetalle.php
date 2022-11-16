<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use App\SIGH\SIGHModels\Maestra\CatalogoBienInsumo;
use App\SIGH\SIGHModels\Maestra\CatalogoServicio;

class RecetaDetalle extends ModelSIGH {

    protected $table = 'RecetaDetalle';

    protected $primaryKey = null;

    public $incrementing = false;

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
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico');
    }
}
