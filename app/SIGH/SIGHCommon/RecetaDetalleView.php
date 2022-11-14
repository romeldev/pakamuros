<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\RecetaEstado;
use App\SIGH\SIGHMaster\RecetaEstadoDetalle;

class RecetaDetalleView extends ModelSIGH {

    protected $table = 'ViewRecetaDetalle';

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

        'Codigo',
        'Descripcion',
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
        return $this->belongsTo(Receta::class, 'idReceta', 'idReceta')->withDefault();
    }

    public function estadoDetalle()
    {
        return $this->belongsTo(RecetaEstadoDetalle::class, 'idEstadoDetalle', 'idEstadoDetalle')->withDefault();
    }
}
