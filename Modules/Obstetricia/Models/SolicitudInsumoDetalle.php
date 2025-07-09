<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class SolicitudInsumoDetalle extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'enf_solicitudes_insumos_detalles';

    protected $primaryKey = 'IdSolicitudInsumoDetalle';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitudInsumo',
        'IdProducto',
        'Cantidad',
    ];

    protected $casts = [
        'IdSolicitudInsumo' => 'integer',
        'IdProducto' => 'integer',
    ];

    public function solicitudInsumo()
    {
        return $this->belongsTo(SolicitudInsumo::class, 'IdSolicitudInsumo', 'IdSolicitudInsumo');
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto', 'IdProducto');
    }
}