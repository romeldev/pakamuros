<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use App\Models\Atencion;
use App\Models\Paciente;
use App\User;
use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{

    protected $table = "ce_odont_evaluaciones";
    protected $dateFormat = "d-m-Y H:i:s";

    protected $fillable = [
        'atencion_id',
        'paciente_id',
        'paciente_hc',
        'riesgo_caries_ini_id',
        'riesgo_caries_fin_id',
        'etapa_vida_id',
        'fecha_estimada_parto',
        'edad_text',
        'telefono',
        'cpn',
        'edad_gestacional',
        'especialista_id',
        'fecha_ultimo_tratamiento'
    ];

    protected $casts = [
        'fecha_estimada_parto' => 'date:d-m-Y',
        'etapa_vida_id' => 'integer',
        'especialista_id' => 'integer',
        'paciente_id' => 'integer',
        'riesgo_caries_ini_id' => 'integer',
        'riesgo_caries_fin_id' => 'integer',
    ];

    public function etapaVida()
    {
        return $this->belongsTo(EtapaVida::class, 'etapa_vida_id');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'atencion_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function especialista()
    {
        return $this->belongsTo(User::class, 'especialista_id');
    }

    public function tratamientos(){
        return $this->hasMany(Tratamiento::class, 'evaluacion_id');
    }

    public function lastTratamiento(){
        return $this->hasOne(Tratamiento::class, 'evaluacion_id')->latest();
    }

    public function dientesIniciales()
    {
        return $this->hasMany(CondicionDiente::class, 'evaluacion_id')->WhereIsOnlyEvaluacion()->with('diente', 'condicion');
    }

    public function riesgoCariesInicial()
    {
        return $this->belongsTo(RiesgoCaries::class, 'riesgo_caries_ini_id');
    }

    public function riesgoCariesFinal()
    {
        return $this->belongsTo(RiesgoCaries::class, 'riesgo_caries_fin_id');
    }
}
