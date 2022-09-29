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
        'etapa_vida_id',
        'fecha_estimada_parto',
        'edad_text',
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

    public function dientesIniciales()
    {
        return $this->hasMany(CondicionDiente::class, 'evaluacion_id')->with('diente', 'condicion');
    }
}
