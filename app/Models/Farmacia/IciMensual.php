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
        return FactCatalogoBienesInsumos::Where('Codigo',$this->codigo_med)->first()->Nombre;
    }
}
