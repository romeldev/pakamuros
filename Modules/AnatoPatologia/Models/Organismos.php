<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;

//PARA EXAMENES A ELEGIR EN LA SOLICITUD
class Organismos extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoOrganismos';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdAnatoOrganismos';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAnatoOrganismos',
        'Descripcion',
    ];

    protected $casts = [
        'IdAnatoOrganismos' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdAnatoOrganismos,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdAnatoOrganismos = $request->IdAnatoOrganismos;

        $this->Descripcion = $request->Descripcion;

        $this->save();

        return $this;
    }

}
