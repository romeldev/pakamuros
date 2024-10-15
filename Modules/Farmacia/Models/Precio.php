<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Servicio;
use App\User;

class Precio extends ModelSIGH
{
    protected $table = 'FactCatalogoBienesInsumos';

    protected $fillable = [
        'IdProducto',
        'Codigo',
        'Nombre',
        'NombreComercial',
        'IdGrupoFarmacologico',
        'IdSubGrupoFarmacologico',
        'IdPartida',
        'IdCentroCosto',
        'PrecioCompra',
        'PrecioDistribucion',
        'PrecioDonacion',
        'PrecioUitCompra',
        'IdTipoSalidaBienInsumo',
        'StockMinimo',
        'TipoProducto',
        'Denominacion',
        'Concentracion',
        'Presentacion',
        'FormaFarmaceutica',
        'MaterialEnvase',
        'PresentacionEnvase',
        'Frabicante',
        'IdPaisOrigen',
        'Petitorio',
        'TipoProductoSismed',
        'CodigoSiga'

    ];

    public $casts = [
        'IdProducto' => 'integer',
    ];

    public function farmPrecio()
    {
        return $this->belongsTo(farmHistPrecio::class, 'IdProducto', 'idProducto');
    }
    public function tipoInsumo()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class, 'idTipoSalidaBienInsumo', 'idTipoSalidaBienInsumo');
    }
    

    public function saveData($request)
    {
        // $this->IdProducto = $request->IdProducto;
        $this->Codigo = $request->Codigo;
        $this->Nombre = '';
        $this->idTipoSalidaBienInsumo = '';
        $this->save();

        $farmHisPrecio = new farmHistPrecio();
        $farmHisPrecio->idProducto = $this->idProducto;
        $farmHisPrecio->PrecioCompra = $request->PrecioCompra;
        $farmHisPrecio->save(); // Guardar el precio en la tabla farmHisPrecio

       
        return $this;
    }

}
