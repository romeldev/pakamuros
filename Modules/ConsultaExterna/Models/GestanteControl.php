<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;

class GestanteControl extends ModelBase
{
    protected $table = 'gestante_controles';

    protected $primaryKey = 'IdControl';

    public $timestamps = false;

    protected $fillable = [
        'IdPeriodo',
        'FechaHoraControl',
        'EdadGestacional',
        'PesoMadre',
        'Temperatura',
        'PresionArterial',
        'PulsoMaterno',
        'Situacion',
        'Prestacion',
        'Posicion',
        'Fcf',
        'MovFetal',
        'ProteinuriaCualitativa',
        'Edema',
        'RefrejoOsteotendinoso',
        'ExamenPezon',
        'IndicFierroAcFolico',
        'ConsumoFe',
        'IndicCalcio',
        'IndicAcFolico',
        'OrientConsej',
        'Psicoprofilaxis',
        'EgEcoControl',
        'PerfilBiofisico',
        'FechaCita',
        'VisitaDomiciliaria',
        'PlanParto',
        'Acompaniante',
        'IdEstablecimiento',
        'IdResponsable',
        'Observaciones',
    ];

    protected $casts = [
        'FechaHoraControl' => 'datetime',
        'FechaCita' => 'datetime',
        'IdEstablecimiento' => 'integer',
        'IdResponsable' => 'integer',
    ];

    public function periodo()
    {
        return $this->belongsTo(GestantePeriodo::class, 'IdPeriodo');
    }
}
