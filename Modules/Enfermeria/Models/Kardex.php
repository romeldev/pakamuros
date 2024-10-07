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

    public function atencion(){
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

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

    public function saveData($data)
    {
        $exits = isset($this->IdKardex);
        $this->IdAtencion = $data['IdAtencion'];
        $this->IdEmpleado = $data['IdEmpleado'];
        $this->IdServicio = $data['IdServicio'];
        $this->Secuencia = $data['Secuencia'];
        $this->FechaApertura = $data['FechaApertura'];

        $this->save();
        if (!$exits) {
            $newRegistro['IdKardex'] = $this->IdKardex;
            $newRegistro['Edad'] = $this->atencion->Edad;
            $newRegistro['IdTipoEdad'] = $this->atencion->IdTipoEdad;
            $newRegistro['Peso'] = $this->atencion->atencionCe->TriajePeso;
            $newRegistro['IdFuenteFinanciamiento'] = $this->atencion->idFuenteFinanciamiento;
            $newRegistro['IdTipoFinanciamiento'] = $this->atencion->IdFormaPago;
            $newRegistro['CodigoAsegurado'] = $this->atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado;
            $this->registro->saveData($newRegistro);
        }

        auditStore($this, $exits ? 'ACTUALIZO' : 'REGISTRO');

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
