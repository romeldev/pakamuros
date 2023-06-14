<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoBienesInsumos extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table = 'FactCatalogoBienesInsumos';
    protected $primaryKey = 'IdProducto';
    public $incrementing = false;

    protected $casts = [
        'Codigo' => 'string',
    ];
}
