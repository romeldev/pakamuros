<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;

class SolicitudInsumo extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'enf_solicitudes_insumos';

    protected $primaryKey = 'IdEvolucion';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdEmpleado',
        'IdServicio',
        'SecuenciaEstancia',
        'Fecha',
        'Observacion',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEmpleado' => 'integer',
        'IdServicio' => 'integer',
        'SecuenciaEstancia' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }

    public function solicitudInsumoDetalles()
    {
        return $this->hasMany(SolicitudInsumoDetalle::class, 'IdSolicitudInsumo', 'IdSolicitudInsumo');
    }

    public function saveData($request)
    {
        if(!$this->IdEvolucion){
            $this->IdAtencion = $request->IdAtencion;
            $this->Fecha = $request->Fecha;
            $this->IdEmpleado = $request->IdEmpleado;
            $this->SecuenciaEstancia = $request->SecuenciaEstancia;
        }

        $this->Observacion = $request->Observacion;
        return $this;
    }
}