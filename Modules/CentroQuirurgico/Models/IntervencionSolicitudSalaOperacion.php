<?php

namespace Modules\CentroQuirurgico\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Configuracion\FactCatalogoServicios;

class IntervencionSolicitudSalaOperacion extends Model
{
    protected $table = 'cqx_intervencion_solicitud_sala_operacion';
    public $timestamps = false;
    protected $fillable = [
        "producto_id",
        "CodigoCIE10",
        "tipo",
        "solicitud_id"
    ];

    //product from FactCatalogoProducto table
    public function producto()
    {
        return $this->belongsTo(FactCatalogoServicios::class, 'producto_id');
    }

}
