<?php

namespace App\Models\HistoriaClinica;

use App\Models\Paciente;
use App\Models\Servicio;
use App\SIGH\Models\Common\Atencion;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class MovimientoHistoriaClinica extends Model
{
    public $timestamps = false;
    protected $table = 'MovimientosHistoriaClinica';
    protected $primaryKey = 'IdMovimiento';
    protected $connection = 'sqlsrv_sigh';
    protected $appends       = ['MovimientoDevolucion'];
    
    

    public function getIsReturnAttribute()
    {
        return $this->IdMotivo == 9;
    }
    public function getTiempoFueraAttribute()
    {
        $diff = null;
        if (!$this->IsReturn) {
            $FechaMovimiento = needle($this->MovimientoDevolucion)->FechaMovimiento ?? Carbon::now();
            //dd(dateFormat($this->FechaMovimiento, 'Y-m-d H:i:s'));
            $diff = Carbon::parse($this->FechaMovimiento)->diffInHours($FechaMovimiento);
        }
        return $diff;
    }

    public function getShowAlertAttribute()
    {

        return $this->funShowAlert($this->destino->tipoServicio);
    }

    public function funShowAlert($tipoServ)
    {
        $state = false;
        if (!$this->IsReturn) {
            $horas = $this->TiempoFuera;
            if ($horas > 24) {
                switch ($tipoServ->Abreviatura) {
                    case 'HOSP':
                        $state = $horas > 48;
                        break;

                    default:
                        $state = $horas > 24;
                        break;
                }
            }
        }
        return $state;
    }

    public function getMovimientoDevolucionAttribute()
    {
        return !$this->IsReturn ? self::orderBy('FechaMovimiento')
            ->where('IdPaciente', $this->IdPaciente)
            ->whereRaw("FechaMovimiento > {ts'$this->FechaMovimiento'}")->where('IdMotivo', 9)->first() : null;
    }

    public function motivo()
    {
        return $this->belongsTo(MotivoMovimientoHistoria::class, 'IdMotivo');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente');
    }
    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }


    public function origen()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioOrigen');
    }

    public function destino()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioDestino');
    }

    public function empleadoArchivo()
    {
        return $this->belongsTo(User::class, 'IdEmpleadoArchivo');
    }
}
