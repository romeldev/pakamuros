<?php

namespace Modules\SIS\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\DiagnosticoV;

class FuaAtencionAdicional extends ModelBase {

    protected $table = 'fua_atencion_adicionales';

    protected $primaryKey =  'id';

    public $timestamps = false;

    protected $fillable = [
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
