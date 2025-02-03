<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Illuminate\Database\Eloquent\SoftDeletes;
use \Modules\Common\Models\Interconsulta;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\Especialidad;

class KardexInterconsultaEjecutada extends ModelBase
{
    use SoftDeletes;
    protected $table = "EnfKardexInterconsultasEjecutadas";
    protected $primaryKey = "IdInterconsultaEjecutada";
    public $timestamps = false;

    protected $fillable = [
        'IdSeguimiento',
        'IdInterconsulta',
        'IdTurno',
        'IdEstado',
        "FechaHoraEjecucion",
        "FechaHoraRegistro",
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'IdInterconsulta' => 'integer',
        'IdTurno' => 'integer',
        'IdEstado' => 'integer',
        "FechaHoraEjecucion" => "datetime",
        "FechaHoraRegistro" => "datetime",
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

    public function interconsulta(){
        return $this->belongsTo(Interconsulta::class, 'IdInterconsulta')->withDefault();
    }

    public function servicioSolicitado(){
        return $this->hasOneThrough(Servicio::class, Interconsulta::class, 'IdInterconsulta', 'IdServicio', 'IdInterconsulta', 'IdServicio')->withDefault();
    }

    public function especialidadSolicitada(){
        return $this->hasOneThrough(Especialidad::class, Interconsulta::class, 'IdInterconsulta', 'IdEspecialidad', 'IdInterconsulta', 'IdEspecialidadSolicitada')->withDefault();
    }

    public function saveData($data)
    {
        $exits = isset($this->IdInterconsultaEjecutada);
        $this->IdSeguimiento    = $data['IdSeguimiento'];
        $this->IdInterconsulta  = $data['IdInterconsulta'];
        $this->IdTurno          = $data['IdTurno'];
        $this->IdEstado         = $data['IdEstado'];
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
