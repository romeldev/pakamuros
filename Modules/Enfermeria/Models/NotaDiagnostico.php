<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;

class NotaDiagnostico extends ModelBase {

    protected $table = 'EnfNotasDiagnosticos';

    protected $primaryKey = 'IdNotaDiagnostico';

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
        return $this->belongsTo(NotaEnfermeria::class, 'IdNota', 'IdNota')->withDefault();
    }


    public function saveData($request)
    {
       
        $this->IdNota = $request->IdNota;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->Descripcion = $request->Descripcion;
  
        
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
