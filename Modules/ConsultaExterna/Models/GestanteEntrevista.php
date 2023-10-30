<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;

class GestanteEntrevista extends ModelBase
{
    protected $table = 'gestante_entrevistas';

    protected $primaryKey = 'IdEntrevista';

    public $timestamps = false;

    protected $fillable = [
        'IdPeriodo',
        'TieneEcografia',
        'EcoCantSemanas',
        'EcoCantDias',
        'FechaEcografica',
        'FechaUltimRegla',
        'Fpp',
        'FppTipoCalculo',
        'EsEmbarazoGemelar',
        'EmbarazoGemelarCant',
        'PesoPreGestacional',
        'NroPartos',
        'NroPartosPretermino',
        'NroAbortos',
        'NroHijosVivos',
    ];

    protected $casts = [
        'IdPeriodo' => 'integer',
        'TieneEcografia' => 'boolean',
        'EcoCantSemanas' => 'integer',
        'EcoCantDias' => 'integer',
        'FechaEcografica' => 'datetime',
        'FechaUltimRegla' => 'datetime',
        'Fpp' => 'datetime',
        'EsEmbarazoGemelar' => 'boolean',
        'EmbarazoGemelarCant' => 'integer',
        'NroPartos' => 'integer',
        'NroPartosPretermino' => 'integer',
        'NroAbortos' => 'integer',
        'NroHijosVivos' => 'integer',
    ];


    public function periodo()
    {
        return $this->belongsTo(GestantePeriodo::class, 'IdPeriodo');
    }
}
