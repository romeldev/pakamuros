<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Farmacia\Saldo;

class CatalogoPaqueteDetalleV extends ModelSIGH {

    protected $table = 'ViewFacturacionCatalogoPaquetes';

    protected $primaryKey = 'idFactPaquete';

    protected $fillable = [
        'idPuntoCarga',
        'idProducto',
        'Cantidad',
        'Precio',
        'Importe',
        'Codigo',
        'Nombre',
    ];

    protected $casts = [
        'idPuntoCarga' => 'integer',
        'idProducto' => 'integer',
        'Cantidad' => 'integer',
    ];

    public function scopeDinamicPrice($query)
    {
        return $query->when($this->idPuntoCarga == 5, function($q){
            return $q->with('farmPrecios');
        }, function($q) {
            return $q->with('servPrecios');
        });
    }

    public function farmPrecios()
    {
        return $this->hasMany(CatalogoBienInsumoHosp::class, 'IdProducto', 'idProducto');
    }
    public function servPrecios()
    {
        return $this->hasMany(CatalogoServiciosHosp::class, 'IdProducto', 'idProducto');
    }

    public function farmSaldos()
    {
        return $this->hasMany(Saldo::class, 'idProducto', 'idProducto')->where('idPuntoCarga', 5)
            ->whereHas('almacen', function($query){
                return $query->where([
                    'idTipoSuministro' => '01',
                    'idEstado' => 1,
                    'idTipoLocales' => 'F',
                ]);
            })
        ;
    }
}
