<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Empleado;
use Modules\Firma\Models\Doc;

class Subprocesos extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoSubprocesos';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdSubproceso';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = true;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdInforme',

        'Tejido',
        'UsuarioTejido',
        'FechaTejido',

        'Inclusion',
        'UsuarioInclusion',
        'FechaInclusion',

        'Corte',
        'UsuarioCorte',
        'FechaCorte',
        
        'Coloracion',
        'UsuarioColoracion',
        'FechaColoracion',

        'Lamina',
        'DescripcionPrelectura',
        'UsuarioLamina',
        'FechaLamina',

        'Prelectura',
        'UsuarioPrelectura',
        'FechaPrelectura',
    ];

    protected $casts = [
        'IdInforme' => 'integer',
        'Tejido' => 'boolean',
        'FechaTejido' => 'datetime',
        'Inclusion' => 'boolean',
        'FechaInclusion' => 'datetime',
        'Corte' => 'boolean',
        'FechaCorte' => 'datetime',
        'Coloracion' => 'boolean',
        'FechaColoracion' => 'datetime',
        'Lamina' => 'boolean',
        'FechaLamina' => 'datetime',
        'Prelectura' => 'boolean',
        'FechaPrelectura' => 'datetime',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdSubproceso,
            ];
        });
    }

    public function saveData($request)
    {
        $this->Descripcion = $request->Descripcion;
        $this->IdInforme = $request->IdInforme;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->TipoSubproceso = $request->TipoSubproceso;
        $this->IdUsuario = $request->IdUsuario;

        $this->save();

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }
    public function informes()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(Informes::class, 'IdInforme', 'IdInforme');
    }
    public function usuarioTejido()
    {
        return $this->belongsTo(Empleado::class, 'UsuarioTejido', 'IdEmpleado');  // Relación con el modelo Empleado
    }
    public function usuarioInclusion()
    {
        return $this->belongsTo(Empleado::class, 'UsuarioInclusion', 'IdEmpleado');  // Relación con el modelo Empleado
    }
    public function usuarioCorte()
    {
        return $this->belongsTo(Empleado::class, 'UsuarioCorte', 'IdEmpleado');  // Relación con el modelo Empleado
    }
    public function usuarioColor()
    {
        return $this->belongsTo(Empleado::class, 'UsuarioColoracion', 'IdEmpleado');  // Relación con el modelo Empleado
    }
    public function usuarioLamina()
    {
        return $this->belongsTo(Empleado::class, 'UsuarioLamina', 'IdEmpleado');  // Relación con el modelo Empleado
    }
    public function usuarioLectura()
    {
        return $this->belongsTo(Empleado::class, 'UsuarioPrelectura', 'IdEmpleado');  // Relación con el modelo Empleado
    }

}
