<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\SIGHCommon\Empleado;
use App\SIGH\SIGHCommon\Paciente;

class Triaje extends ModelBase {

    protected $table = "em_triajes";

    // public $timestamps = false;

    const TIPO_SERVICIO_CE = 1;
    const TIPO_SERVICIO_EM = 2;
    const TIPO_SERVICIO_HO = 3;

    const SERVICIO_TRIAGE_EM = 299;

    const TIPO_PREADMIN = 1;
    const TIPO_CONSULTA = 2;
    const TIPO_VISITA = 3;

    protected $fillable = [
        //SIGNOS VITALES
        'anamnesis_id',
        'tipo', //triaje_ingreso, triaje_consulta, triaje_visita
        'presion',
        'temp',
        'peso',
        'talla',
        'pulso',
        'sato2',
        'fc',
        'fr',
        'tipo_servicio_id',
        'servicio_id',
        'empleado_id',
        'paciente_id',
        'atencion_id',
        'visita_id',

    ];

    protected $casts = [
        'anamnesis_id' => 'integer',
        'tipo_servicio_id' => 'integer',
        'servicio_id' => 'integer',
        'empleado_id' => 'integer',
        'paciente_id' => 'integer',
        'atencion_id' => 'integer',
        'visita_id' => 'integer',

        'servicio_id_envio' => 'integer',
        'origen_id' => 'integer',
        'gravedad_id' => 'integer',
        'edad' => 'integer',
        'tipo_edad_id' => 'integer',
        'sexo_id' => 'integer',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id', 'IdPaciente')->withDefault();
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id', 'IdEmpleado')->withDefault();
    }

    public function anamnesis()
    {
        return $this->belongsTo(Anamnesis::class, 'anamnesis_id', 'id')->withDefault();
    }

    public function deleteData()
    {
        $this->anamnesis()->delete();
        return $this->delete();
    }

    public function saveData($request)
    {
        // guardar anamnesis
        $this->saveAnamnesis($request);

        $this->tipo = $request->tipo;
        $this->presion = $request->presion;
        $this->temp = $request->temp;
        $this->peso = $request->peso;
        $this->talla = $request->talla;
        $this->pulso = $request->pulso;
        $this->sato2 = $request->sato2;
        $this->fc = $request->fc;
        $this->fr = $request->fr;
        $this->tipo_servicio_id = $request->tipo_servicio_id;
        $this->servicio_id = $request->servicio_id;
        $this->empleado_id = $request->empleado_id;
        $this->paciente_id = $request->paciente_id;
        $this->atencion_id = $request->atencion_id;
        $this->visita_id = $request->visita_id;
        $this->anamnesis_id = $this->anamnesis->id;

        $this->servicio_id_envio = $request->servicio_id_envio;
        $this->origen_id = $request->origen_id;
        $this->gravedad_id = $request->gravedad_id;
        $this->edad = $request->edad;
        $this->tipo_edad_id = $request->tipo_edad_id;
        $this->sexo_id = $request->sexo_id;

        // dd($this->toArray());
        $this->save();
        return $this;
    }

    public function saveAnamnesis($request)
    {
        $this->anamnesis->tipo = $request['tipo'];
        $this->anamnesis->motivo_consulta = $request['anamnesis.motivo_consulta'];
        $this->anamnesis->tiempo_enfermedad = $request['anamnesis.tiempo_enfermedad'];
        $this->anamnesis->relato = $request['anamnesis.relato'];
        $this->anamnesis->antecedentes = $request['anamnesis.antecedentes'];
        $this->anamnesis->ef_general = $request['anamnesis.ef_general'];
        $this->anamnesis->ef_respiratorio = $request['anamnesis.ef_respiratorio'];
        $this->anamnesis->ef_cardiovascular = $request['anamnesis.ef_cardiovascular'];
        $this->anamnesis->ef_abdomen = $request['anamnesis.ef_abdomen'];
        $this->anamnesis->ef_neurologico = $request['anamnesis.ef_neurologico'];
        $this->anamnesis->ef_genitorurinario = $request['anamnesis.ef_genitorurinario'];
        $this->anamnesis->ef_locomotor = $request['anamnesis.ef_locomotor'];
        $this->anamnesis->ef_otros = $request['anamnesis.ef_otros'];
        $this->anamnesis->evolucion = $request['anamnesis.evolucion'];
        $this->anamnesis->tipo_servicio_id = $request['anamnesis.tipo_servicio_id'];
        $this->anamnesis->servicio_id = $request['servicio_id'];
        $this->anamnesis->empleado_id = $request['empleado_id'];
        $this->anamnesis->paciente_id = $request['paciente_id'];
        $this->anamnesis->atencion_id = $request['atencion_id'];
        $this->anamnesis->visita_id = $request['visita_id'];
        $this->anamnesis->save();
        return $this->anamnesis;
    }
}
