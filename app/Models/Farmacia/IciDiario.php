<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;

class IciDiario extends Model
{
    //protected $connection   = "sqlsrv_sigh";
    protected $table = 'ICI_DIARIO';
    public $incrementing = false;

    protected $casts = [
        'PRECIO_ADQUISICION' => 'double',
        'PRECIO_OPERACION'   => 'double',
        'CODIGO_MED'         => 'string',
        'IDPRODUCTO'         => 'integer',
    ];

    public function getProductoAttribute()
    {
        return $this->item->Nombre;
    }
    public function item()
    {
        return $this->belongsTo(FactCatalogoBienesInsumos::class, 'IDPRODUCTO');
    }
}
