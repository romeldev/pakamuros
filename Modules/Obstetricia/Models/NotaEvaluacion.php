<?php

namespace Modules\Obstetricia\Models;

use Carbon\Carbon;
use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;

class NotaEvaluacion extends ModelBase {

    protected $table = 'EnfNotasEvaluaciones';

    protected $primaryKey = 'IdNotaEvalucion';

    public $timestamps = false;

    protected $fillable = [
        'IdNota',
        'FechaRegistro',
        'Descripcion',
        'IdNotaEvalucion'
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
