<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class CondicionDiente extends Model
{
    protected $table = "ce_odont_condicion_diente";
    public $timestamps = false;

    protected $fillable = [
        "evaluacion_id",
        "tratamiento_id",
        "diente_id",
        "seccion_id",
        "condicion_id",
        "estado"
    ];

    protected $casts = [
        "estado" => "boolean",
        "evaluacion_id" => "integer",
        "tratamiento_id" => "integer",
        "diente_id" => "integer",
        "seccion_id" => "integer",
        "condicion_id" => "integer"
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class);
    }

    public function diente()
    {
        return $this->belongsTo(Diente::class);
    }

    public function seccion()
    {
        return $this->belongsTo(TipoSeccionDental::class, 'seccion_id');
    }

    public function condicion()
    {
        return $this->belongsTo(Condicion::class);
    }

    public function scopeWhereIsOnlyEvaluacion($query)
    {
        return $query->whereNull('tratamiento_id');
    }

    public static function storeCondicionesDientes($dientes, $evaluacionId, $tratamientoId = null)
    {
        $condiciones = [];
        foreach ($dientes as $key => $diente) {
            foreach ($diente['condicionesExport'] as $key => $condicion) {
                $condicion = needle($condicion);
                $condiciones[] = CondicionDiente::create([
                    'evaluacion_id' => $evaluacionId,
                    'tratamiento_id' => $tratamientoId,
                    'diente_id' => $diente['id'],
                    'seccion_id' => $condicion->seccion_id,
                    'condicion_id' => $condicion->condicion_id,
                    'estado' => $condicion->estado
                ]);
            }
        }
        return $condiciones;
    }
}
