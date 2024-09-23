<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosHosp extends Model
{
    protected $table = 'SIGH.dbo.FactCatalogoServiciosHosp';

    public $timestamps = false;

    public function catalogoServiciosPtos()
    {
        return $this->belongsTo(FactCatalogoServiciosPtos::class, 'IdProducto');
    }
}
