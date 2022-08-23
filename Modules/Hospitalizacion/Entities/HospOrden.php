<?php

namespace Modules\Hospitalizacion\Entities;

use App\Models\Atencion;
use App\Models\Paciente;
use App\Models\Servicio;
use App\User;
use Illuminate\Database\Eloquent\Model;

class HospOrden extends Model
{
    protected $connection = 'sqlsrv';
    protected $dateFormat = "d-m-Y H:i:s";
    protected $table = "hosp_ordenes";

    protected $fillable = [
        "especialista_id",
        "paciente_id",
        "servicio_id",
        "atencion_id",
        "fecha_hospitalizacion",
        "hora_hospitalizacion",
        "fecha_estimada_qx",
        "apoderado",
        "cama",
        "telefono_apoderado",
        "observacion"
    ];
    protected $casts = [
        'fecha_hospitalizacion' => 'date:Y-m-d',
        'fecha_estimada_qx' => 'date:Y-m-d',
        'hora_hospitalizacion' => 'time:H:i:s',
    ];
    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'atencion_id');
    }
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'servicio_id');
    }
    public function diagnosticos()
    {
        return $this->hasMany(HospDiagnosticoOrden::class, 'orden_id');
    }
    public function especialista(){
        return $this->belongsTo(User::class,'especialista_id');
    }
}
