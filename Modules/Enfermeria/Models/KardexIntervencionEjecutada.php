<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use Modules\Facturacion\Models\CatalogoServicio;

class KardexIntervencionEjecutada extends ModelBase
{
    use SoftDeletes;
    protected $table = "EnfKardexIntervencionesEjecutadas";
    protected $primaryKey = "IdIntervencionEjecutada";
    public $timestamps = false;

    protected $fillable = [
        'IdSeguimiento',
        'IdTipoFinanciamiento',
        'IdTipo',
        'IdProducto',
        'IdFrecuencia',
        'FrecuenciaPersonalizada',
        'IdEstado',
        'IdTurno',
        'IdEstado',
        'IdEmpleado',
        'Valor',
        "FechaHoraEjecucion",
        "FechaHoraRegistro",
        "Observaciones",
    ];

    protected $casts = [
        'IdSeguimiento'         => 'integer',
        'IdTipoFinanciamiento'  => 'integer',
        'IdTipo'                => 'integer',
        'IdProducto'            => 'integer',
        'IdFrecuencia'          => 'integer',
        'IdEstado'              => 'integer',
        'IdTurno'               => 'integer',
        'IdEmpleado'            => 'integer',
        "FechaHoraEjecucion"    => "datetime",
        "FechaHoraRegistro"     => "datetime",
    ];

    public function seguimiento()
    {
        return $this->belongsTo(KardexSeguimiento::class, 'IdSeguimiento')->withDefault();
    }

    public function tipo()
    {
        return $this->belongsTo(KardexTipoIntervencion::class, 'IdTipo')->withDefault();
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'IdTurno')->withDefault();
    }

    public function frecuencia()
    {
        return $this->belongsTo(RecetaFrecuencia::class, 'IdFrecuencia', 'IdFrecuencia')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(EstadoEjecucion::class, 'IdEstado')->withDefault();
    }

    // public function intervencion(){
    //     return $this->belongsTo(KardexIntervencion::class, 'IdIntervencion')->withDefault();
    // }

    public function getFrecuenciaTextAttribute()
    {
        return $this->IdFrecuencia == 1 ? $this->FrecuenciaPersonalizada : $this->frecuencia->Descripcion;
    }

    public function getIntervencionTextAttribute()
    {
        return $this->IdTipo == 8 ? $this->Servicio->Nombre : $this->Tipo->Descripcion;
    }

    public function saveData($data)
    {
        $exits = isset($this->IdIntervencionEjecutada);
        $this->IdSeguimiento            = $data['IdSeguimiento'];
        $this->IdTipo                   = $data['IdTipo'];
        $this->IdProducto               = $data['IdProducto'];
        $this->IdFrecuencia             = $data['IdFrecuencia'];
        $this->FrecuenciaPersonalizada  = $data['FrecuenciaPersonalizada'];
        $this->IdTipoFinanciamiento     = $data['IdTipoFinanciamiento'];
        $this->IdEmpleado               = $data['IdEmpleado'] ?? auth()->id();
        $this->IdTurno                  = $data['IdTurno'];
        $this->IdEstado                 = $data['IdEstado'];
        $this->Valor                    = $data['Valor'];
        $this->FechaHoraEjecucion       = $data['FechaHoraEjecucion'] ?? now();
        $this->FechaHoraRegistro        = $data['FechaHoraRegistro'] ?? now();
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
