<?php

namespace App\Models\HistoriaClinica;

use App\Models\Paciente;
use App\Models\Servicio;
use Illuminate\Database\Eloquent\Model;

class MovimientoHistoriaClinica extends Model
{
    public $timestamps = false;
    protected $table = 'MovimientosHistoriaClinica';
    protected $primaryKey = 'IdMovimiento';
    protected $connection = 'sqlsrv_sigh';


    public function motivo()
    {
        return $this->belongsTo(MotivoMovimientoHistoria::class,'IdMotivo');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class,'IdPaciente');
    }

    public function origen()
    {
        return $this->belongsTo(Servicio::class,'IdServicioOrigen');
    }

    public function destino()
    {
        return $this->belongsTo(Servicio::class,'IdServicioDestino');
    }

}
