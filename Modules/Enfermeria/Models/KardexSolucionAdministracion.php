<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Illuminate\Database\Eloquent\SoftDeletes;

class KardexSolucionAdministracion extends ModelBase
{
    use SoftDeletes;
    protected $table = "EnfKardexSolucionAdministraciones";
    protected $primaryKey = "IdSolucionAdministracion";
    public $timestamps = false;

    protected $fillable = [
        'IdSolucion',
        'IdSeguimiento',
        'IdTurno',
        'IdEstado',
        "FechaHoraRegistro",
        "FechaHoraInicio",
        "FechaHoraFin"
    ];

    protected $casts = [
        'IdSolucion' => 'integer',
        'IdSeguimiento' => 'integer',
        'IdTurno' => 'integer',
        'IdEstado' => 'integer',
        "FechaHoraRegistro" => "datetime",
        "FechaHoraInicio" => "datetime",
        "FechaHoraFin" => "datetime"
    ];

    public function solucion()
    {
        return $this->belongsTo(KardexSolucion::class, 'IdSolucion')->withDefault();
    }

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

    public function saveData($data)
    {
        $exits = isset($this->IdSolucionAdministracion);
        $this->IdSolucion = $data['IdSolucion'];
        $this->IdSeguimiento = $data['IdSeguimiento'];
        $this->IdEstado = $data['IdEstado'];
        $this->IdTurno = $data['IdTurno'];
        $this->FechaHoraRegistro = $data['FechaHoraRegistro'] ?? now();
        $this->FechaHoraInicio = $data['FechaHoraInicio'];
        $this->FechaHoraFin = $data['FechaHoraFin'];
        $this->save();

        auditStore($this, $exits ? 'ACTUALIZO' : 'REGISTRO');
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        auditStore($this, 'ELIMINO');
        return true;
    }
}
