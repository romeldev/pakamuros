<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class TipoFinanciamiento extends ModelSIGH {

    protected $table = 'TiposFinanciamiento';

    protected $primaryKey = 'IdTipoFinanciamiento';

    protected $fillable = [
        'Descripcion',
        'esOficina',
        'esSalida',
        'SeIngresPrecios',
        'EsFarmacia',
        'idCajaTiposComprobante',
        'tipoVenta',
        'SeImprimeComprobante',
        'esFuenteFinanciamiento',
        'GeneraPago',
        'idTipoConcepto',
        'PorcPrecio',
    ];

    protected $casts = [
        'esFuenteFinanciamiento' => 'boolean',
    ];

    public function tarifas()
    {
        return $this->hasMany(Tarifa::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento');
    }
}