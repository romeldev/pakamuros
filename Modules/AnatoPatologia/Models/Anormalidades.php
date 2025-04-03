<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;

//PARA EXAMENES A ELEGIR EN LA SOLICITUD
class Anormalidades extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoAnormalidades';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdAnatoAnormalidades';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAnatoAnormalidades',
        'Descripcion',
    ];

    protected $casts = [
        'IdAnatoAnormalidades' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdAnatoAnormalidades,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdAnatoAnormalidades = $request->IdAnatoAnormalidades;

        $this->Descripcion = $request->Descripcion;

        $this->save();

        return $this;
    }

}
