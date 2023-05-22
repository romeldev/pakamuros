<?php

namespace App\SIGH\Models\Laboratorio;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Empleado;
use Awobaz\Compoships\Compoships;

class ResultadoItem extends ModelSIGH {

    use Compoships;

    protected $table = 'LabResultadoPorItems';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idOrden',
        'idProductoCpt',
        'ordenXresultado',
        'ValorNumero',
        'ValorResultado',
        'ValorTexto',
        'ValorCombo',
        'ValorCheck',
        'realizaAnalisis',
        'idUsuario',
        'Fecha',
        'Canal',
    ];

    protected $casts = [
        'idOrden' => 'integer',
        'idProductoCpt' => 'integer',
        'ordenXresultado' => 'integer',
        'realizaAnalisis' => 'integer',
        'idUsuario' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function empleadoRealizaAnalisis()
    {
        return $this->belongsTo(Empleado::class, 'realizaAnalisis', 'IdEmpleado');
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'idUsuario', 'IdEmpleado');
    }

    public function itemCpt()
    {
        return $this->belongsTo(ItemCpt::class, ['idProductoCpt', 'ordenXresultado'], ['idProductoCpt', 'ordenXresultado']);
    }
}
