<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Illuminate\Database\Eloquent\SoftDeletes;

class KardexIntervencionEjecutada extends ModelBase
{
    use SoftDeletes;
    protected $table = "EnfKardexIntervencionesEjecutadas";
    protected $primaryKey = "IdIntervencionEjecutada";
    public $timestamps = false;

    protected $fillable = [
        'IdSeguimiento',
        'IdIntervencion',
        'IdTurno',
        'IdEstado',
        'Valor',
        "FechaHoraEjecucion",
        "FechaHoraRegistro",
    ];

    protected $casts = [
        'IdSeguimiento'         => 'integer',
        'IdIntervencion'        => 'integer',
        'IdTurno'               => 'integer',
        'IdEstado'              => 'integer',
        "FechaHoraEjecucion"    => "datetime",
        "FechaHoraRegistro"     => "datetime",
    ];

    public function seguimiento()
    {
        return $this->belongsTo(KardexSeguimiento::class, 'IdSeguimiento')->withDefault();
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'IdTurno')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(EstadoEjecucion::class, 'IdEstado')->withDefault();
    }

    public function intervencion(){
        return $this->belongsTo(KardexIntervencion::class, 'IdIntervencion')->withDefault();
    }

    public function getIntervencionTextAttribute()
    {
        return $this->Intervencion->IdProducto ? $this->Intervencion->Servicio->Nombre : $this->Intervencion->Tipo->Descripcion;
    }

    public function saveData($data)
    {
        $exits = isset($this->IdIntervencionEjecutada);
        $this->IdSeguimiento    = $data['IdSeguimiento'];
        $this->IdIntervencion   = $data['IdIntervencion'];
        $this->IdTurno          = $data['IdTurno'];
        $this->IdEstado         = $data['IdEstado'];
        $this->Valor            = $data['Valor'];
        $this->FechaHoraEjecucion   = $data['FechaHoraEjecucion'] ?? now();
        $this->FechaHoraRegistro    = $data['FechaHoraRegistro'] ?? now();
        $this->save();

        $json = $exits ?  json_encode($this->getChanges()) : $this->toJson();
        $accion = $exits ? 'ACTUALIZO' : 'REGISTRO';
        auditStore($this, $accion, null, $json);
        return $this;
    }

    public function deleteData()
    {
        $json = $this->toJson();
        $this->delete();
        auditStore($this, 'ELIMINO', null, $json);
        return true;
    }
}
