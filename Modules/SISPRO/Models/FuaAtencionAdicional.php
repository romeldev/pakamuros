<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;

class FuaAtencionAdicional extends ModelSISPRO {

    protected $table = 'fua_atencion_adicionales';

    protected $primaryKey =  'id';

    public $timestamps = false;

    protected $fillable = [
        'IdFuaAtencion',
        'Peso',
        'Talla',
        'Presion',
        // de la gestante
        'GesCpn',
        'GesEdadGestacional',
        'GesAlturaUterina',
        'GesPartoVertical',
        'GesNroCtrlPuerperio',
        // Del recien nacido
        'RnEdadGestacional',
        'RnApgar1',
        'RnApgar5',
        'RnCorteTardioCordon',
        // Todos
        'TodosNroCred',
        'TodosRnPrematuro',
        'TodosBajoPesoNacer',
        'TodosEnfCongenita',
        'TodosNroFamiliaresGest',
        'TodosPab',
        'TodosTabEedpTepsi',
        'TodosConsejeriaNutricional',
        'TodosConsejeriaIntegral',
        'TodosImc',

        // Joven y adulto
        'JoadEvaluacionIntegral',
        // Adulto mayor
        'AdmaVacam',
        'AdmaTamizajeSaludMental',

        // Vacunas
        'VacunaBcg',
        'VacunaDtp',
        'VacunaApo',
        'VacunaAsa',
        'VacunaSpr',
        'VacunaSr',
        'VacunaHvb',
        'VacunaInfluenza',
        'VacunaParotid',
        'VacunaRubeola',
        'VacunaRotavirus',
        'VacunaDtAdulto',
        'VacunaIpv',
        'VacunaPentaval',
        'VacunaAntiamarilica',
        'VacunaAntineumoc',
        'VacunaAntitetanica',
        'VacunaCompletasEdad',
        'VacunaVph',
        'VacunaOtraVacuna',
        'VacunaGruposRiesgoHvb',

    ];

    protected $casts = [
        'IdFuaAtencion' => 'integer',
    ];

    public function fuaAtencion()
    {
        return $this->belongsTo(FuaAtencion::class, 'CodigoDx', 'codigoCIEsinPto')->withDefault();
    }
}
