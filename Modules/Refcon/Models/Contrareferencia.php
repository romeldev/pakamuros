<?php

namespace Modules\Refcon\Models;

class Contrareferencia extends Solicitud {

    public $timestamps = false;

    public $attributes = [
        'Tipo' => Solicitud::TIPO_CONTRAREFERENCIA
    ];


    public function saveData($request)
    {
        $this->save();
        dd('contrareferencia', $this->toArray());
        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveTratamientos($request->Tratamientos);
    }
}

