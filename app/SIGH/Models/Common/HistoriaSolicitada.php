<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use Modules\ArchivoClinico\Models\MovimientoHistoria;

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

    public function atencion(){
        return $this->belongsTo(Atencion::class, 'IdAtencion');
    }

    public function servicio(){
        return $this->belongsTo(Servicio::class, 'IdServicio','IdServicio');
    }

    public function paciente(){
        return $this->belongsTo(Paciente::class, 'IdPaciente','IdPaciente');
    }

    public function ultimoMovimiento(){
        return $this->hasOne(MovimientoHistoria::class, 'IdPaciente', 'IdPaciente')->latest('IdMovimiento');
    }

}
