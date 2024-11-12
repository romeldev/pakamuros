<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Evolucion;

class EvolucionIndicacion extends ModelBase {

    protected $table = "evoluciones_indicaciones";

    protected $primaryKey = 'IdIndicacion';

    public $timestamps = false;

    protected $fillable = [
        'IdEvolucion',
        'Descripcion',
    ];

    protected $casts = [
        'IdEvolucion' => 'integer',
    ];

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion')->withDefault();
    }

    public function saveData($request)
    {
        $this->IdEvolucion = $request->IdEvolucion;
        $this->Descripcion = $request->Descripcion;
        $this->save();
        // dd('EvolucionIndicacion', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
