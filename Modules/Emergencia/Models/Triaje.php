<?php

namespace Modules\Emergencia\Models;

use Illuminate\Database\Eloquent\Model;

class Triaje extends Model {

    protected $table = "em_triajes";

    public $timestamps = false;

    const TIPO_SERVICIO_CE = 1;
    const TIPO_SERVICIO_EM = 2;
    const TIPO_SERVICIO_HO = 3;

    const SERVICIO_TRIAGE_EM = 299;

    protected $fillable = [
        //SIGNOS VITALES
        'sv_presion',
        'sv_temp',
        'sv_peso',
        'sv_talla',
        'sv_pulso',
        'sv_sato2',
        'sv_fc',
        'sv_fr',

        // ANAMNESIS
        'tipo', //triaje_ingreso, triaje_consulta, triaje_visita
        'motivo_consulta',
        'tiempo_enfermedad',
        'relato',
        'antecedentes',
        'ef_general',
        'ef_respiratorio',
        'ef_ardiovascular',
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
