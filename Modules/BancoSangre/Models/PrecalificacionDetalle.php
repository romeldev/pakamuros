<?php

namespace Modules\BancoSangre\Models;

use App\Models\ModelBase;

class PrecalificacionDetalle extends ModelBase
{

    protected $table = "bs_precalificacion_detalles";
    protected $with = ['permanencia'];

    protected $fillable = [
        "solicitud_id",
        "permanencia_id",
        "precalificacion_id",
        "fecha_habilitacion",
        "motivo",
        "tiempo"
    ];

    protected $casts = [
        "solicitud_id" => 'integer',
        "permanencia_id" => 'integer',
        "precalificacion_id" => 'integer'
    ];


    public function permanencia()
    {
        return $this->belongsTo(Permanencia::class);
    }

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function storeOrUpdate(array $data): Self
    {
        $this->solicitud_id = $data['SolicitudId'];
        $this->permanencia_id = $data['PermanenciaId'];
        $this->precalificacion_id = $data['PrecalificacionId'];
        $this->fecha_habilitacion = $data['FechaHabilitacion'];
        $this->motivo = $data['Motivo'];
        $this->tiempo = $data['Tiempo'];
        $this->save();

        //update relations
        $this->solicitud->precalificacion_id = $this->precalificacion_id;
        $this->solicitud->save();
        return $this;
    }
}
