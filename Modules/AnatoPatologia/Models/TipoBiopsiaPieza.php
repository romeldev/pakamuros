<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;

// MODELO DE LAS 6 SOLICITUDES PRESENTES HASTA EL MOMENTO
class TipoBiopsiaPieza extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoTipoBiopsiaPieza';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdBiopsiaPieza';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdBiopsiaPieza',
        'Descripcion',
    ];

    protected $casts = [
        'IdBiopsiaPieza' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdBiopsiaPieza,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdBiopsiaPieza = $request->IdBiopsiaPieza;

        $this->Descripcion = $request->Descripcion;

        $this->save();

        return $this;
    }

}
