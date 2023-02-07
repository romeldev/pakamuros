<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;


class Alergia extends ModelBase {

    protected $table = 'Alergias';

    protected $primaryKey = 'IdAlergia';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'Respuesta',
        'IdPaciente',
    ];

    protected $casts = [
        'IdPaciente' => 'integer',
    ];

    public function saveData($request)
    {
        $this->IdPaciente = $request->IdPaciente;
        $this->Descripcion = $request->Descripcion;
        $this->Respuesta = $request->Respuesta;
        $this->save();
        // dd('alergia', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
