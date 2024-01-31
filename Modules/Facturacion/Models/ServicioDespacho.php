<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Diagnostico;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

class ServicioDespacho extends ModelSIGH {

    use HasCompositePrimaryKey, Compoships;
    
    protected $table = 'FacturacionServicioDespacho';

    protected $primaryKey = ['idOrden', 'IdProducto'];

    public $incrementing = false;

    protected $fillable = [
        'idOrden',      // pk
        'IdProducto',   // pk
        'Cantidad',
        'Precio',
        'Total',
        'labConfHIS',
        'GrupoHIS',
        'SubGrupoHIS',
        'idReceta',
        'idDiagnostico',
    ];

    protected $casts = [
        'idOrden' => 'integer',
        'IdProducto' => 'integer',
        'Cantidad' => 'integer',
        'GrupoHIS' => 'integer',
        'SubGrupoHIS' => 'integer',
        'idReceta' => 'integer',
        'idDiagnostico' => 'integer',
    ];

    public function servicio()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function serviciosFinanciamiento()
    {
        return $this->hasMany(ServicioFinanciamiento::class, ['idOrden', 'idProducto'], ['idOrden', 'IdProducto']);
    }

    public function ordenesServicioPago()
    {
        return $this->hasMany(OrdenServicioPago::class, 'idOrden', 'idOrden');
    }
}
