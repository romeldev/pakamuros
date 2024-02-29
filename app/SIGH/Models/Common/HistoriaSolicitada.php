<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use Modules\ArchivoClinico\Models\MovimientoHistoria;
use App\Models\Admision\FacturacionCuentaAtencion;

class HistoriaSolicitada extends ModelSIGH {

    protected $table = 'HistoriasSolicitadas';

    protected $primaryKey = 'IdHistoriaSolicitada';

    protected $fillable = [
        'IdHistoriaSolicitada',
        'IdPaciente',
        'FechaSolicitud',
        'HoraSolicitud',
        'FechaRequerida',
        'HoraRequerida',
        'IdMotivo',
        'IdServicio',
        'Observacion',
        'IdMovimiento',
        'IdEmpleadoSolicita',
        'FechaHoraReg',
        'IdAtencion',
    ];

    protected $casts = [
        'FechaSolicitud' => 'date',
        'FechaRequerida' => 'date',
        'FechaHoraReg' => 'datetime',
    ];

    public function atencion(){ //all
        return $this->belongsTo(Atencion::class, 'IdAtencion');
    }

    public function servicio(){ //all
        return $this->belongsTo(Servicio::class, 'IdServicio','IdServicio');
    }

    public function paciente(){ //all
        return $this->belongsTo(Paciente::class, 'IdPaciente','IdPaciente');
    }

    public function ultimoMovimiento(){ //all
        return $this->hasOne(MovimientoHistoria::class, 'IdPaciente', 'IdPaciente')->latest('IdMovimiento');
    }

    public function facturacionCuentaAtencion(){ //all
        return $this->belongsTo(FacturacionCuentaAtencion::class,'IdAtencion', 'IdCuentaAtencion');
    }
}
