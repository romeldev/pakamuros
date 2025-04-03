<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;

//PARA EXAMENES A ELEGIR EN LA SOLICITUD
class MetodoEvaluacion extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoMetodoEvaluacion';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdAnatoMetodoEvaluacion';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAnatoMetodoEvaluacion',
        'Descripcion',
    ];

    protected $casts = [
        'IdAnatoMetodoEvaluacion' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdAnatoMetodoEvaluacion,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdAnatoMetodoEvaluacion = $request->IdAnatoMetodoEvaluacion;

        $this->Descripcion = $request->Descripcion;

        $this->save();

        return $this;
    }

}
