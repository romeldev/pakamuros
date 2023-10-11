<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;

class ServicioDespacho extends ModelSIGH {
    
    use HasCompositePrimaryKey;
    
    protected $table = 'FacturacionServicioDespacho';

    protected $primaryKey = ['idOrden', 'IdProducto'];

    public $incrementing = false;

    protected $fillable = [
        'idOrden', //PK
        'IdProducto',//PK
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
        'FechaCreacion' => 'datetime',
        'idOrden' => 'integer',
        'IdProducto' => 'integer',
        'idReceta' => 'integer',
        'idDiagnostico' => 'integer',
    ];


    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto');
    }
}
