<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use Carbon\Carbon;

class EstanciaHospitalaria extends ModelSIGH {

    protected $table = 'AtencionesEstanciaHospitalaria';
    protected $primaryKey = 'IdEstanciaHospitalaria';

    protected $fillable = [
        'DiasEstancia',
        'IdAtencion',
        'IdFacturacionServicio',
        'IdMedicoOrdena',
        'IdCama',
        'IdServicio',
        'HoraDesocupacion',
        'FechaDesocupacion',
        'HoraOcupacion',
        'FechaOcupacion',
        'Secuencia',
        'IdEstanciaHospitalaria',
        'LlegoAlServicio',
        'idProducto',
        'IdMedicoOrdenaOrigen',
        // 'IdDiagnosticoTrasferencia',
    ];

    protected $casts = [
        'FechaOcupacion' => 'date',
        'FechaDesocupacion' => 'date',
    ];

    public function calDiasEstancia()
    {
        try {
            if($this->FechaOcupacion && $this->HoraOcupacion && $this->FechaDesocupacion && $this->HoraDesocupacion) {
                $horaFechaOcupacion = Carbon::parse($this->FechaOcupacion->format('d-m-Y').' '.$this->HoraOcupacion);
                $horaFechaDesocupacion = Carbon::parse($this->FechaDesocupacion->format('d-m-Y').' '.$this->HoraDesocupacion);
                $horas = $horaFechaDesocupacion->diffInHours($horaFechaOcupacion);
                $dias = number_format($horas/24, 3);
                return $dias;
            }
            return 0;
        } catch (\Exception $e) {
            return 0;
        }
        
    }

    public function servicio()
    {
        return $this->belongsTo(servicio::class, 'IdServicio', 'IdServicio');
    }

    public function medicoOrdena()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoOrdena', 'IdMedico');
    }

    public function medicoOrdenaOrigen()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoOrdenaOrigen', 'IdMedico');
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'IdCama', 'IdCama');
    }
}