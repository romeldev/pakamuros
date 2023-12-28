<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;

class EstadoRegistroProgramacion extends ModelSISRRHH
{
    protected $table = 'EstadoRegistroProgramacion'; 
    protected $primaryKey = 'IdEstadoRegistroProgramacion';
    protected $fillable = [
        'EstadoRegistro',
        'IdEstadoRegistroAnterior',
        'TerminaFlujo',
        'IdEmpleado'        
    ];
    protected $casts = [
        'IdEstadoRegistroProgramacion' => 'integer',
        'IdEstadoRegistroAnterior' => 'integer',
        'IdEmpleado' => 'integer',          
    ];

    public function Empleados(){
        return $this->belongsTo(Empleados::class,'IdEmpleado');
    }

}
