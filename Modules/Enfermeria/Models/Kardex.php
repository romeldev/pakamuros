<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Servicio;

class Kardex extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'EnfKardex';

    protected $primaryKey = 'IdKardex';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdEmpleadoRegistro',
        'IdEmpleadoResponsable',
        'IdServicio',
        'Secuencia',
        'FechaApertura',
        'FechaCierre',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEmpleado' => 'integer',
        'IdServicio' => 'integer',
        'Secuencia' => 'integer',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdAtencion', 'IdAtencion',
            [ 'IdAtencion', 'Secuencia' ],
            [ 'IdAtencion', 'Secuencia' ],
        );
    }

    public function saveData($request)
    {
        $this->IdAtencion = $request->IdAtencion;
        $this->IdEmpleado = $request->IdEmpleado;
        $this->IdServicio = $request->IdServicio;
        $this->Secuencia = $request->Secuencia;
        $this->FechaApertura = $request->FechaApertura;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}

