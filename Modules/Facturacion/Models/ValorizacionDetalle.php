<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class ValorizacionDetalle extends ModelSIGH {

    protected $table = 'FactValorizacionDetalles';

    protected $primaryKey = 'IdDetalle';

    const TIPO_PRODUCTO_BIEN = 'B';
    const TIPO_PRODUCTO_SERVICIO = 'S';

    protected $fillable = [
        'IdValorizacion',
        'Fecha',
        'TipoProducto',
        'IdFinanciamiento',
        'IdProducto',
        'Precio',
        'CantidadSolicitada',
        'CantidadDespachada',
        'TotalSolicitado',
        'TotalDespachado',
        'IdDiagnostico',
        'EsManual',
        'Excluir',
        'Observacion',
        'Descripcion',
    ];

    protected $casts = [
        'IdValorizacion' => 'integer',
        'IdGrupo' => 'integer',
        'Fecha' => 'datetime',
        'IdFinanciamiento' => 'integer',
        'TipoProducto' => 'string',
        'IdProducto' => 'integer',
        'Precio' => 'float',
        'CantidadSolicitada' => 'integer',
        'CantidadDespachada' => 'integer',
        'TotalSolicitado' => 'float',
        'TotalDespachado' => 'float',
        'Total' => 'float',
        'IdDiagnostico' => 'integer',
        'EsManual' => 'boolean',
        'Excluir' => 'boolean',
        'Observacion' => 'string',
        'Descripcion' => 'string',
    ];

    public function Valorizacion()
    {
        return $this->belongsTo(Valorizacion::class, 'IdValorizacion');
    }
}
