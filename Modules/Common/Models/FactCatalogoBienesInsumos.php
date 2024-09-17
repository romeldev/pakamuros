<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoBienesInsumos extends Model
{
    protected $table = 'SIGH.dbo.FactCatalogoBienesInsumos';
    protected $primaryKey = 'IdProducto';

    protected $fillable = [
        'Codigo',
        'Nombre',
    ];

    public function catalogoBienesInsumosHosp()
    {
        return $this->hasOne(FactCatalogoBienesInsumosHosp::class, 'IdProducto', 'IdProducto');
    }
}
