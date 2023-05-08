<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;

class TerapiaSesion extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ce_terapias_sesiones';

    protected $primaryKey = 'IdSesion';

    public $timestamps = false;

    const ESTADO_CANCELADO = 0;
    const ESTADO_EJECUTADO = 1;

    protected $fillable = [
        'IdOrden',
        'IdTerapia',
        'IdEmpleado',
        'Fecha',
        'Estado',
        'Comentario',
    ];

    protected $casts = [
        'IdOrden' => 'integer',
        'IdTerapia' => 'integer',
        'IdEmpleado' => 'integer',
        'Estado' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function terapiaOrden()
    {
        return $this->belongsTo(TerapiaOrden::class, 'IdOrden', 'IdOrden');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }

    public function terapia()
    {
        return $this->belongsTo(Terapia::class, 'IdTerapia', 'IdTerapia');
    }

    public function saveData($request) {

        if(!$this->IdSesion) {
            $this->IdEmpleado = auth()->id();
            $this->IdOrden = $request->IdOrden;
            $this->Estado = self::ESTADO_EJECUTADO;
        }
        $this->Fecha = $request->Fecha;
        $this->Comentario = $request->Comentario;
        $this->save();
        // dd('session', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}

