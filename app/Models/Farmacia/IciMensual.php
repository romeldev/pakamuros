<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;

class IciMensual extends Model
{
    //protected $connection   = "sqlsrv_sigh";
    protected $table = 'ici_mensual';
    public $incrementing = false;

    protected $casts = [
        'precio' => 'double',
    ];

    public function getProductoAttribute()
    {
        return optional($this->item)->Nombre ?? $this->itemById->Nombre;
    }

    public function item(){
        return $this->hasOne(FactCatalogoBienesInsumos::class,'Codigo','codigo_med');
    }

    public function itemById(){
        return $this->hasOne(FactCatalogoBienesInsumos::class,'IdProducto','idproducto');
    }
}
