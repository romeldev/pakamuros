<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\Sexo;

class Ingreso extends ModelBase {

    protected $table = "em_ingresos";

    protected $primaryKey = 'IdIngreso';

    const CREATED_AT = 'FechaCreacion';

    const UPDATED_AT = 'FechaEdicion';

    protected $fillable = [
        'IdServicioTriaje',
        'IdOrigenAtencion',

        // PACIENTE
        'IdSiaSis',
        'IdDocIdentidad',
        'NroDocumento',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'IdTipoEdad',
        'Edad',
        'IdTipoSexo',
        'FechaNacimiento',
        'Telefono',
        'AcompanianteParentesco',
        'AcompanianteNombre',

        'IdUsuario',
        'FechaCreacion',
        'FechaEdicion',
        'FechaRegistro',
    ];

    protected  $appends  = [
        'EdadDescripcion'
    ];

    protected $casts = [
        'IdServicioTriaje' => 'integer',
        'IdOrigenAtencion' => 'integer',
        'IdSiaSis' => 'integer',
        'IdDocIdentidad' => 'integer',
        'IdTipoEdad' => 'integer',
        'IdTipoSexo' => 'integer',
        'IdUsuario' => 'integer',
        'FechaNacimiento' => 'datetime',
        'FechaCreacion' => 'datetime',
        'FechaEdicion' => 'datetime',
        'FechaRegistro' => 'datetime',
    ];

    public function getEdadDescripcionAttribute()
    {
        $IdTipoEdad = $this->IdTipoEdad;
        $Edad = $this->Edad;

        if($IdTipoEdad == Edad::YEARS) {
            return "$Edad años";
        }else if($IdTipoEdad == Edad::MONTHS) {
            return "$Edad meses";
        }else if($IdTipoEdad == Edad::DAYS) {
            return "$Edad dias";
        }else if($IdTipoEdad == Edad::HOURS) {
            return "$Edad horas";
        }
        return null;
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->Nombres,
        ]));
    }
    public function getNombresApellidosAttribute()
    {
        return trim(implode(" ", [
            $this->Nombres,
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
        ]));
    }

    public function sisFiliacion()
    {
        return $this->belongsTo(SisFiliacion::class, 'IdSiaSis', 'idSiasis')->withDefault();
    }

    public function signosVitales()
    {
        return $this->hasOne(SignosVitales::class, 'IdIngreso', 'IdIngreso')->withDefault();
    }

    public function triaje()
    {
        return $this->hasOne(Triaje::class, 'IdIngreso', 'IdIngreso')->withDefault();
    }

    public function filiacionSis()
    {
        return $this->belongsTo(SisFiliacion::class, 'IdSiaSis', 'idSiasis')->withDefault();
    }

    public function servicioTriaje()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioTriaje', 'IdServicio')->withDefault();
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado')->withDefault();
    }

    public function origenAtencion()
    {
        return $this->belongsTo(OrigenAtencion::class, 'IdOrigenAtencion', 'IdOrigenAtencion')->withDefault();
    }

    public function tipoSexo()
    {
        return $this->belongsTo(Sexo::class, 'IdTipoSexo', 'IdTipoSexo')->withDefault();
    }

    public function tipoEdad()
    {
        return $this->belongsTo(Edad::class, 'IdTipoEdad', 'IdTipoEdad')->withDefault();
    }

    public function docIdentidad()
    {
        return $this->belongsTo(DocIdentidad::class, 'IdDocIdentidad', 'IdDocIdentidad')->withDefault();
    }

    public function saveData($request)
    {
        // Asignar todos los valores
        $this->fill([
            'FechaRegistro' => $request->FechaRegistro,
            'IdServicioTriaje' => $request->IdServicioTriaje,
            'IdOrigenAtencion' => $request->IdOrigenAtencion,
            'IdSiaSis' => $request->IdSiaSis,
            'IdDocIdentidad' => $request->IdDocIdentidad,
            'ApellidoPaterno' => $request->ApellidoPaterno,
            'ApellidoMaterno' => $request->ApellidoMaterno,
            'Nombres' => $request->Nombres,
            'IdTipoEdad' => $request->IdTipoEdad,
            'IdTipoSexo' => $request->IdTipoSexo,
            'Edad' => $request->Edad,
            'FechaNacimiento' => $request->FechaNacimiento,
            'Telefono' => $request->Telefono,
            'AcompanianteNombre' => $request->AcompanianteNombre,
            'AcompanianteParentesco' => $request->AcompanianteParentesco,
            'IdUsuario' => auth()->id(),
            'NroDocumento' => ($request->IdDocIdentidad == 0) ? null : $request->NroDocumento
        ]);

        // Guardar siempre primero
        $this->save();

        // Si es documento tipo 0, actualizar con el ID generado
        if ($this->IdDocIdentidad == 0) {
            $this->NroDocumento = $this->IdIngreso;
            $this->save();
        }

        return $this;
    }


    public function deleteData()
    {
        $this->signosVitales()->delete();
        $this->triaje->deleteData();
        return $this->delete();
    }
}
