<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\CatalogoBienInsumo;
use App\SIGH\SIGHMaster\CatalogoServicio;

class RecetaDetalle extends ModelSIGH {

    protected $table = 'RecetaDetalle';

    protected $primaryKey = 'idReceta_idItem';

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
            return $this->belongsTo(CatalogoBienInsumo::class, 'idItem', 'IdProducto');
        }else {
            return $this->belongsTo(CatalogoServicio::class, 'idItem', 'IdProducto');
        }
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico');
    }
}
