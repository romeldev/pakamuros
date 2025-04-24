<?php

namespace Modules\Obstetricia\Models;

use Carbon\Carbon;
use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;

class NotaIntervencion extends ModelBase {

    protected $table = 'EnfNotasIntervenciones';

    protected $primaryKey = 'IdNotaIntervencion';

    public $timestamps = false;

    protected $fillable = [
        'IdNota',
        'FechaRegistro',
        'Descripcion',
    ];

    protected $casts = [
        'IdNota' => 'integer',
    ];

    public function nota()
    {
        return $this->belongsTo(NotaObstetricia::class, 'IdNota', 'IdNota')->withDefault();
    }

    public function saveData($request)
    {
        $this->IdNota = $request->IdNota;
        // $this->FechaRegistro = $request->FechaRegistro;
        $this->FechaRegistro = $request ? Carbon::create($request->FechaRegistro)->format('d/m/Y H:i:s') : null;
        $this->Descripcion = $request->Descripcion;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
