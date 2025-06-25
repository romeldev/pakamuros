<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use Awobaz\Compoships\Compoships;
use App\SIGH\Models\Maestra\RecetaVia;
use App\SIGH\Models\Maestra\RecetaEstadoDetalle;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class DetalleDosis extends ModelBase {

    use Compoships;

    protected $table = 'cqx_DetalleDosis';

    protected $primaryKey = 'IdDetalleDOsis';

    public $timestamps = false;

    protected $fillable = [
        'Dosis', 
        'IdReceta',      
        'FechaRegistro',
        'Estado',
        'IdItem',
        'idRecetaDetalleUlima',
        'IdVia',
        'HoraRegistro'
        
    ];

    protected $casts = [
        'IdDetalleDOsis' => 'integer',
        'IdItem' => 'integer',
        'IdVia' => 'integer',
       'idRecetaDetalleUlima' => 'integer',
       'IdReceta' => 'integer'
        
    ];


    public function item()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdItem', 'IdProducto');
    }
      public function via()
    {
        return $this->belongsTo(RecetaVia::class, 'IdVia', 'IdViaAdministracion')->withDefault();
    }
          public function detallesRecetaDetalleUltima()
    {
        return $this->hasMany(RecetaDetalleUltima::class, 'idRecetaDetalleUlima', 'IdDetalleDOsis');
    }
    
   
}
