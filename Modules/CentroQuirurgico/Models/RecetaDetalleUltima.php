<?php

namespace Modules\CentroQuirurgico\Models;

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
        'Estado',
        'IdRecetaCabeceraUltima'
        
    ];

    protected $casts = [
        'id' => 'integer',
        'IdReceta' => 'integer',
        'IdVia' => 'integer',
        'IdItem' => 'integer',
        'IdRecetaCabeceraUltima'=> 'integer',
       
        
    ];

    public function recetaDetalle()
    {
        return $this->hasMany(RecetaCabeceraUltima::class, 'IdRecetaCabeceraUltima', 'id');
    }
    public function item()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdItem', 'IdProducto');
    }
    public function via()
    {
        return $this->belongsTo(RecetaVia::class, 'IdVia', 'IdViaAdministracion')->withDefault();
    }
    
    // public function detallesDosis()
    // {
    //     return $this->hasMany(DetalleDosis::class, 'idRecetaDetalleUlima', 'id');
    // }
        public function detallesDosis()
    {
        return $this->hasMany(DetalleDosis::class, 'idRecetaDetalleUlima', 'id');
    }
 
  
  
   
}
