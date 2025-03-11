<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Empleado;
use Modules\Firma\Models\Doc;

class InformesMicro extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoInformesMicro';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdInformeMicro';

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
                'value' => $item->IdInformeMicro,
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
    public function informesMicro()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(Informes::class, 'IdInforme', 'IdInforme');
    }
    public function usuarioMicro()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado');  // Relación con el modelo Empleado
    }

    public function diagnosticosInf()
    {
        return $this->hasMany(DetalleDiagnosticoInf::class, 'IdInformeMicro', 'IdInformeMicro');
    }

}
