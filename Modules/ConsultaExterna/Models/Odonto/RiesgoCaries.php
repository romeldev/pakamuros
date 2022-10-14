<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class RiesgoCaries extends Model
{

    protected $table = "ce_odont_riesgos_caries";
    protected $dateFormat = "d-m-Y H:i:s";

    protected $fillable = [
        "evaluacion_id",
        "cons_azucar_id",
        "estado_higiene_id",
        "exp_caries_id",
        "nivel_riesgo_id",
        "indice_pb",
        "indice_pc",
        "iho_s",
    ];

    protected $casts = [
        "cons_azucar_id" => "integer",
        "estado_higiene_id" => "integer",
        "exp_caries_id" => "integer",
        "nivel_riesgo_id" => "integer",
    ];

    public function indiceHigieneOral()
    {
        return $this->hasMany(IndHigOralSimp::class, 'riesgo_caries_id');
    }

    public function consumoAzucar()
    {
        return $this->belongsTo(NivelConsAzucar::class, 'cons_azucar_id');
    }

    public function estadoHigiene()
    {
        return $this->belongsTo(NivelEstadoHigiene::class, 'estado_higiene_id');
    }

    public function experienciaCaries()
    {
        return $this->belongsTo(NivelExpCaries::class, 'exp_caries_id');
    }

    public function nivelRiesgo()
    {
        return $this->belongsTo(NivelRiesgoCaries::class, 'nivel_riesgo_id');
    }

    public static function storeOrUpdate($data)
    {
        $riesgoCaries = self::find($data['id']);
        if ($riesgoCaries) {
            $riesgoCaries->update($data);
        } else {
            $riesgoCaries = self::create($data);
        }
        $indiceHigOral = collect($data['indice_hig_oral']);
        $indiceHigOral->each(function ($item) use ($riesgoCaries) {
            $indHigOral = IndHigOralSimp::find(needle($item)->id);
            if ($indHigOral) {
                $indHigOral->resultado = $item['resultado'];
                $indHigOral->save();
            } else {
                $indHigOral = IndHigOralSimp::create([
                    'plantilla_id' => $item['plantilla_id'],
                    'riesgo_caries_id' => $riesgoCaries->id,
                    'resultado' => $item['resultado']
                ]);
            }
        });
        return $riesgoCaries;
    }
}
