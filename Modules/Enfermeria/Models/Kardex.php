<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Atencion;

class Kardex extends ModelBase
{

    use \Awobaz\Compoships\Compoships;
    protected $table = 'EnfKardex';
    protected $primaryKey = 'IdKardex';
    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdEmpleado',
        'IdServicio',
        'Secuencia',
        'FechaRegistro',
        'FechaApertura',
        'FechaCierre',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEmpleado' => 'integer',
        'IdServicio' => 'integer',
        'Secuencia' => 'integer',
        'FechaRegistro' => 'datetime',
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

    public function registro()
    {
        return $this->hasOne(KardexRegistro::class, 'IdKardex', 'IdKardex')->withDefault();
    }

    public function estancia()
    {
        return $this->belongsTo(
            Estancia::class,
            'IdAtencion',
            'IdAtencion',
            ['IdAtencion', 'Secuencia'],
            ['IdAtencion', 'Secuencia'],
        );
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function saveData($data)
    {
        $this->IdAtencion = $data['IdAtencion'];
        $this->IdEmpleado = $data['IdEmpleado'];
        $this->IdServicio = $data['IdServicio'];
        $this->Secuencia = $data['Secuencia'];
        $this->FechaApertura = $data['FechaApertura'];
        if (!isset($this->IdKardex)) {
            // $newRegistro['']
        }

        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
