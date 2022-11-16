<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;
use App\SIGH\SIGHModels\Common\TipoFinanciamiento;

// CatalogoServicioFinanciamiento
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
        'IdTipoFinanciamiento' => 'integer',
        'IdProducto' => 'integer',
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

}
