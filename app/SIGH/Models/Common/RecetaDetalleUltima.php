<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;
use Awobaz\Compoships\Compoships;
use App\SIGH\Models\Maestra\RecetaVia;
use App\SIGH\Models\Maestra\RecetaEstadoDetalle;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class RecetaDetalleUltima extends ModelBase {

    use Compoships;

    protected $table = 'cqx_RecetaDetalleUltima';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'IdReceta',       
        'DosisUnitaria',
        'IdVia',
        'IdItem',
        'FechaRegistro',
        'Estado'
        
    ];

    protected $casts = [
        'id' => 'integer',
        'IdReceta' => 'integer',
        'IdVia' => 'integer',
        'IdItem' => 'integer',
       
        
    ];

    public function recetaDetalle()
    {
        return $this->belongsTo(RecetaCabeceraUltima::class, 'id', 'id');
    }
    public function item()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdItem', 'IdProducto');
    }
    public function via()
    {
        return $this->belongsTo(RecetaVia::class, 'IdVia', 'IdViaAdministracion')->withDefault();
    }
    
    public function detallesDosis()
    {
        return $this->hasMany(DetalleDosis::class, 'idRecetaDetalleUlima', 'id');
    }
  
   
}
