<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Empleado;
use Modules\Firma\Models\Doc;

class InformesMacro extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoInformesMacro';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdInformeMacro';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = true;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdInforme',

        'Descripcion',
        'FechaRegistro',
        'IdUsuario',
    ];

    protected $casts = [
        'IdInforme' => 'integer',
        'FechaRegistro' => 'datetime',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdInformeMacro,
                'text' => $item->Descripcion,
            ];
        });
    }

    public function saveData($request)
    {
        $this->Descripcion = $request->Descripcion;
        $this->IdInforme = $request->IdInforme;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->IdUsuario = $request->IdUsuario;

        $this->save();

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }
    public function informesMacro()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(Informes::class, 'IdInforme', 'IdInforme');
    }
    public function usuarioMacro()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado');  // Relación con el modelo Empleado
    }

}
