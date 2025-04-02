<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;

//PARA EXAMENES A ELEGIR EN LA SOLICITUD
class CambiosCelulares extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoCambiosCelulares';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdAnatoCambiosCelulares';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAnatoCambiosCelulares',
        'Descripcion',
    ];

    protected $casts = [
        'IdAnatoCambiosCelulares' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdAnatoCambiosCelulares,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdAnatoCambiosCelulares = $request->IdAnatoCambiosCelulares;

        $this->Descripcion = $request->Descripcion;

        $this->save();

        return $this;
    }

}
