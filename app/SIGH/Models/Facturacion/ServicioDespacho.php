<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;
use Modules\Facturacion\Models\CatalogoServicioHosp;
use Modules\Facturacion\Models\FacturacionServiciosDevoluciones;
use Modules\Facturacion\Models\ServicioFinanciamiento;


class ServicioDespacho extends ModelSIGH {
    
    use Compoships, HasCompositePrimaryKey;
    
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

    public function ordenServicio() // all
    {
        return $this->belongsTo(OrdenServicio::class, 'idOrden', 'IdOrden');
    }

    public function catalogoServicioHosp() // all
    {
        return $this->hasMany( CatalogoServicioHosp::class , 'IdProducto', 'IdProducto');
    }

    public function servicioFinanciamiento() //all--
    {
        return $this->hasMany(ServicioFinanciamiento::class, ['idOrden', 'idProducto'],['idOrden', 'IdProducto']);
    }

    public function servicioDevoluciones()// all
    { 
        return $this->hasOne(FacturacionServiciosDevoluciones::class, ['idOrden', 'idProducto'], ['idOrden', 'IdProducto']);
    }

    
}