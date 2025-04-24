<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;

//PARA EXAMENES A ELEGIR EN LA SOLICITUD
class OrigenMuestra extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoOrigenMuestra';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdAnatoOrigenMuestra';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAnatoOrigenMuestra',
        'Descripcion',
    ];

    protected $casts = [
        'IdAnatoOrigenMuestra' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdAnatoOrigenMuestra,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdAnatoOrigenMuestra = $request->IdAnatoOrigenMuestra;

        $this->Descripcion = $request->Descripcion;

        $this->save();

        return $this;
    }

}
