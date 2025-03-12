<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;

// MODELO DE LAS 6 SOLICITUDES PRESENTES HASTA EL MOMENTO
class TipoSolicitud extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoTipoSolicitud';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdTipoSolicitud';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdTipoSolicitud',
        'Descripcion',
    ];

    protected $casts = [
        'IdTipoSolicitud' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSolicitud,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdTipoSolicitud = $request->IdTipoSolicitud;

        $this->Descripcion = $request->Descripcion;

        $this->save();

        return $this;
    }

}
