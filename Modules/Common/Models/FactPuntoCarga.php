<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Servicio;

class FactPuntoCarga extends ModelSIGH {

    protected $table = 'SIGH.dbo.FactPuntosCarga';

    protected $primaryKey = 'IdPuntoCarga';
    public $incrementing = false;

    protected $fillable = [
        'Descripcion',
        'TipoPunto',
        'IdUPS',
        'idServicio',
        'GeneraOrdenMedica', // (new)
        'HL7DefaultType', // (new)
    ];

                                                             // de esta tabla -- de la otra tabla
    public function catalogoServiciosPtos()
    {
        return $this->hasMany(FactCatalogoServiciosPtos::class, 'IdPuntoCarga');
    }

    public function catalogoPaquete()
    {
        return $this->hasMany(FactCatalogoPaquete::class, 'IdPuntoCarga', 'IdPuntoCarga');
    }
}

