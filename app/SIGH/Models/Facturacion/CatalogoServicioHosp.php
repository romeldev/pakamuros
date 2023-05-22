<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\Models\TipoFinanciamiento;

class CatalogoServicioHosp extends ModelSIGH {

    protected $table = 'FactCatalogoServiciosHosp';

    protected $primaryKey = 'IdFinanciamientoCatalogo';

    protected $fillable = [
        'PrecioUnitario',
        'IdProducto',
        'IdTipoFinanciamiento',
        'Activo',
        'SeUsaSinPrecio',
    ];

    protected $casts = [
        'IdProducto' => 'integer',
        'IdTipoFinanciamiento' => 'integer',
        'Activo' => 'boolean',
        'SeUsaSinPrecio' => 'boolean',
    ];

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto');
    }

    public function puntos()
    {
        return $this->hasMany(CatalogoServicioPto::class, 'idProducto', 'IdProducto');
    }

}
