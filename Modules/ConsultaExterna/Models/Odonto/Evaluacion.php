<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use App\Models\Atencion;
use App\Models\Configuracion\FactCatalogoServicios;
use App\Models\Diagnostico;
use App\Models\Paciente;
use App\User;
use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{

    protected $table = "ce_odont_evaluaciones";
    protected $dateFormat = "d-m-Y H:i:s";

    protected $fillable = [
        'cuenta_atencion_id',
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
        'fecha_ultimo_tratamiento',
        'observaciones',
        'cariados',
        'perdidos',
        'obturados',
        'indice_cpod_ceod',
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
        return $this->belongsTo(Atencion::class, 'cuenta_atencion_id','IdCuentaAtencion');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function especialista()
    {
        return $this->belongsTo(User::class, 'especialista_id');
    }

    public function tratamientos()
    {
        return $this->hasMany(Tratamiento::class, 'evaluacion_id');
    }

    public function lastTratamiento()
    {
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

    public function odontodiagnosticos()
    {
        return $this->hasMany(OdontoDiagnostico::class, 'evaluacion_id');
    }

    public function odontoFactCatTratamientos()
    {
        return $this->hasMany(OdontoFactCatTratamiento::class, 'evaluacion_id');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(Diagnostico::class, 'SISJAEN.dbo.ce_odont_diagnostico_evaluacion', 'evaluacion_id', 'diagnostico_id');
    }

    public function factCatTratamientos()
    {
        return $this->belongsToMany(FactCatalogoServicios::class, 'SISJAEN.dbo.ce_odont_evaluacion_factcattratamiento', 'evaluacion_id', 'factcattratamiento_id');
    }

    public function syncDiagnosticos($diagnosticos)
    {
        //RAW SYNC
        $current_ids = $this->odontodiagnosticos()->pluck('diagnostico_id');
        $diagnosticos = collect($diagnosticos);
        $new_ids = $diagnosticos->pluck('diagnostico_id');
        $to_add = $new_ids->diff($current_ids);
        $to_delete = $current_ids->diff($new_ids);
        OdontoDiagnostico::where('evaluacion_id', $this->id)->whereIn('diagnostico_id', $to_delete)->delete();
        foreach ($to_add as $id) {
            $diagnostico = $diagnosticos->where('diagnostico_id', $id)->first();
            OdontoDiagnostico::create([
                'evaluacion_id' => $this->id,
                'diagnostico_id' => $id,
                'clasificacion_id' => $diagnostico['clasificacion_id'],
            ]);
        }
    }

    public function syncFactCatTratamientos($factCatTratamientos)
    {
        //RAW SYNC
        $currents = $this->odontoFactCatTratamientos;
        $factCatTratamientos = collect($factCatTratamientos);
        //ADD NEWS FOR DIAGNOSTICO AND FACTCATTRATAMIENTO
        $factCatTratamientos->each(function ($tratamiento) use ($currents) {
            $match = $currents->contains(function ($current) use ($tratamiento) {
                return $current->diagnostico_id == $tratamiento['diagnostico_id'] && $current->factcattratamiento_id == $tratamiento['factcattratamiento_id'];
            });
            if (!$match) {
                OdontoFactCatTratamiento::create([
                    'evaluacion_id' => $this->id,
                    'diagnostico_id' => $tratamiento['diagnostico_id'],
                    'factcattratamiento_id' => $tratamiento['factcattratamiento_id'],
                ]);
            }
        });
        //REMOVE OLD TRATAMIENTOS
        $currents->each(function ($current) use ($factCatTratamientos) {
            $match = $factCatTratamientos->contains(function ($tratamiento) use ($current) {
                return $current->diagnostico_id == $tratamiento['diagnostico_id'] && $current->factcattratamiento_id == $tratamiento['factcattratamiento_id'];
            });
            if (!$match) {
                $current->delete();
            }
        });
        $this->refresh();
    }
}
