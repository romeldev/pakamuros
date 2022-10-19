<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;

class Anamnesis extends ModelBase {

    protected $table = "em_anamnesis";

    // public $timestamps = false;

    const TIPO_SERVICIO_CE = 1;
    const TIPO_SERVICIO_EM = 2;
    const TIPO_SERVICIO_HO = 3;

    const SERVICIO_TRIAGE_EM = 299;

    const TIPO_PREADMIN = 1;
    const TIPO_CONSULTA = 2;
    const TIPO_VISITA = 3;

    protected $fillable = [
        'tipo', //triaje_ingreso, triaje_consulta, triaje_visita
        'motivo_consulta',
        'tiempo_enfermedad',
        'relato',
        'antecedentes',
        'ef_general',
        'ef_respiratorio',
        'ef_cardiovascular',
        'ef_abdomen',
        'ef_neurologico',
        'ef_genitorurinario',
        'ef_locomotor',
        'ef_otros',
        'evolucion',
        'tipo_servicio_id',
        'servicio_id',
        'empleado_id',
        'paciente_id',
        'atencion_id',
        'visita_id',
    ];

    protected $casts = [
        'tipo_servicio_id' => 'integer',
        'servicio_id' => 'integer',
        'empleado_id' => 'integer',
        'paciente_id' => 'integer',
        'atencion_id' => 'integer',
        'visita_id' => 'integer',
    ];
}
