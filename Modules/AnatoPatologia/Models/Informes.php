<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Empleado;
use Modules\Firma\Models\Doc;

class Informes extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoInformes';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdInforme';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = true;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdSolicitud',

        'EstadoPro',
        'FechaRecepcion',
        'IdUsuario',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'FechaRecepcion' => 'datetime',
        'EstadoPro' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdInforme,
            ];
        });
    }

    public function saveData($request)
    {
        $this->EstadoPro = $request->EstadoPro;
        $this->IdSolicitud = $request->IdSolicitud;
        $this->FechaRecepcion = $request->FechaRecepcion;
        $this->IdUsuario = $request->IdUsuario;

        $this->save();

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }
    public function firma()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdInforme')
            ->where('TipoReporte', Doc::INFORME_ANATO)
            ->withDefault(['TipoReporte' => Doc::INFORME_ANATO]);
    }
    public function solicitudes()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(Solicitudes::class, 'IdSolicitud', 'IdSolicitud');
    }
    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado');  // Relación con el modelo Empleado
    }
    public function detalleCervicalInf()
    {
        return $this->hasOne(DetalleCervicalInforme::class, 'IdInforme', 'IdInforme');
    }
    public function detalleCitologiaInf()
    {
        return $this->hasOne(DetalleCitologiaInforme::class, 'IdInforme', 'IdInforme');
    }

}
