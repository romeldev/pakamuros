<?php

namespace Modules\Odonto\Models;

use App\Models\ModelBase;

class IndHigOralSimp extends ModelBase
{

    protected $table = "OdontoIndicesHigieneOralSimpl";
    public $timestamps = false;

    protected $fillable = [
        "plantilla_id",
        "evaluacion_id",
        "resultado"
    ];

    public function plantilla()
    {
        return $this->belongsTo(PlantillaIndHigOralSimp::class, 'plantilla_id');
    }

    public static function storeOrUpdate(array $indiceHigOral, $evaluacionId)
    {
        collect($indiceHigOral)->each(function ($item) use ($evaluacionId) {
            if (isset($item['id'])) {
                $indiceHigOral = IndHigOralSimp::find($item['id']);
                $indiceHigOral->resultado = $item['resultado'];
                $indiceHigOral->save();
            } else {
                $indiceHigOral = new IndHigOralSimp([
                    'plantilla_id' => $item['plantilla_id'],
                    'resultado' => $item['resultado'],
                    'evaluacion_id' => $evaluacionId
                ]);
                $indiceHigOral->save();
            }
        });
    }
}
