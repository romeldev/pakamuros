<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use App\Models\Configuracion\FactCatalogoServicios;
use App\Models\Diagnostico;
use App\User;
use Illuminate\Database\Eloquent\Model;

class Tratamiento extends Model
{

    protected $table = "ce_odont_tratamientos";
    protected $dateFormat = "d-m-Y H:i:s";

    protected $fillable = [
        "edad",
        "tipo_edad_id",
        "peso",
        "talla",
        "temperatura",
        "presion_arterial",
        "evaluacion_id",
        "plan_tratamiento_id",
        "motivo_atencion",
        "especialista_id",
    ];

    protected $casts = [
        "especialista_id" => "integer",
        "diagnotico_id" => "integer",
        "evaluacion_id" => "integer",
        "plan_tratamiento_id" => "integer",
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class);
    }

    public function condDientes()
    {
        return $this->hasMany(CondicionDiente::class, 'tratamiento_id')->with('diente', 'condicion');
    }

    public function especialista()
    {
        return $this->belongsTo(User::class,'especialista_id');
    }

    public function odontodiagnosticos()
    {
        return $this->hasMany(OdontoDiagnostico::class, 'tratamiento_id');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(Diagnostico::class, 'SISJAEN.dbo.ce_odont_diagnostico_tratamiento', 'tratamiento_id', 'diagnostico_id');
    }

    public function odontoFactCatTratamientos()
    {
        return $this->hasMany(OdontoFactCatTratamiento::class, 'tratamiento_id');
    }

    public function factCatTratamientos(){
        return $this->belongsToMany(FactCatalogoServicios::class, 'SISJAEN.dbo.ce_odont_factcattratamiento_tratamiento', 'tratamiento_id', 'factcattratamiento_id');
    }

    public function syncDiagnosticos($diagnosticos)
    {
        //RAW SYNC
        $current_ids = $this->odontodiagnosticos()->pluck('diagnostico_id');
        $diagnosticos = collect($diagnosticos);
        $new_ids = $diagnosticos->pluck('diagnostico_id');
        $to_add = $new_ids->diff($current_ids);
        $to_delete = $current_ids->diff($new_ids);
        OdontoDiagnostico::where('tratamiento_id', $this->id)->whereIn('diagnostico_id', $to_delete)->delete();
        foreach ($to_add as $id) {
            $diagnostico = $diagnosticos->where('diagnostico_id', $id)->first();
            OdontoDiagnostico::create([
                'tratamiento_id' => $this->id,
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
                    'tratamiento_id' => $this->id,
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
