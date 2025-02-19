<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use Modules\Enfermeria\Models\EscalaCrud;

// Tabla 01. Inputs de codigo y descripcion de paquete
class EscalaAtencion extends ModelBase
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'EnfEscalaAtencion';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdEscalaAtencion';

    public $timestamps = false;
    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAtencion',
        'IdEscala',
        'IdUsuario',
        'FechaRegistro',


    ];
    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEscala' => 'integer', //nECESARIO PARA CARAGAR METADATOS
        'FechaRegistro' => 'datetime',
    ];
    // protected $dates = ['FechaCreacion'];

    // public function saveData($request)
    // {
    //     $this->IdAtencion = $request->IdAtencion;
    //     $this->IdEscala = $request->IdEscala;
    //     $this->save();

    //     return $this;
    // }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function escala()
    {
        return $this->belongsTo(EscalaCrud::class, 'IdEscala', 'Id');
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado');  // Relación con el modelo Empleado
    }

    public function escalaDetalles()
    {
        return $this->hasMany(EscalaAtencionDetalle::class, 'IdEscalaAtencion');
    }

}
