<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;

class PuntoCargaBienInsumo extends ModelSIGH {

    protected $table = 'FactPuntosCargaBienesInsumos';
    protected $primaryKey = 'IdPuntoCargaBienInsumo';

    protected $fillable = [
        'IdPuntoCarga',
        'IdSubGrupoFarmacologico',
    ];

    protected $casts = [
        'IdPuntoCarga' => 'integer',
        'IdSubGrupoFarmacologico' => 'integer',
    ];

    public function puntoCarga() {
        return $this->belongsTo(PuntoCarga::class, 'IdPuntoCarga', 'IdPuntoCarga');
    }

}
