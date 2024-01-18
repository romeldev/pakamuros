<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Empleado;

class FuaObservacion extends ModelSISPRO {

    protected $table = 'fuas_observaciones';

    protected $primaryKey =  'IdObservacion';

    public $timestamps = false;

    protected $fillable = [
        'IdFua',
        'Fecha',
        'Descripcion',
        'IdUsuario',
        'Tipo',
    ];

    protected $casts = [
        'IdFua' => 'integer',
        'IdUsuario' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function fua()
    {
        return $this->belongsTo(Fua::class, 'IdFua', 'IdFua')->withDefault();
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado')->withDefault();
    }

    public function saveData($request)
    {
        $this->IdFua = $request->IdFua;
        $this->Fecha = $request->Fecha;
        $this->Descripcion = $request->Descripcion;
        $this->IdUsuario = auth()->id();
        $this->Tipo = $request->Tipo;
        $this->save();
        // dd('fuaObservacion', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        return true;
    }
}
