<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\Admision\TipoEdad;
use App\Models\Atencion;
use App\Models\Paciente;
use App\Models\Servicio;
use App\User;
use Modules\Hospitalizacion\Entities\HospSolicitud;
use Illuminate\Database\Eloquent\Model;

class SolicitudSalaOperacion extends Model
{
    protected $table = 'cqx_solicitud_sala_operaciones';

    protected $fillable = [
        'usuario_id',
        'atencion_id',
        'paciente_id',
        'especialista_id',
        'asistente_id',
        'servicio_id',
        'tipo_edad_id',
        'solicitud_hosp_id',
        'edad',
        'tipo_solicitud',
        'tiempo_operatorio',
        'fecha_estimada_qx',
        'hemoglobina',
        'grupo_sanguineo',
        'IdSiaSis',
        'observacion',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'tipo_solicitud' => 'boolean',
        'usuario_id' => 'integer',
        'especialista_id' => 'integer',
        'asistente_id' => 'integer',
        'paciente_id' => 'integer',
        'servicio_id' => 'integer',
        'atencion_id' => 'integer',
        'tipo_edad_id' => 'integer',
        'orden_hosp_id' => 'integer',
    ];

    public function setTiempoOperatorioAttribute($value)
    {
        //transform time to minutes
        $this->attributes['tiempo_operatorio'] = $value ? $value * 60 : null;
    }

    public function getTiempoOperatorioAttribute($value)
    {
        //transform integer to time format
        return $value ? $value / 60 : null;
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function especialista()
    {
        return $this->belongsTo(User::class, 'especialista_id');
    }

    public function asistente()
    {
        return $this->belongsTo(User::class, 'asistente_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'servicio_id');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'atencion_id');
    }

    public function tipo_edad()
    {
        return $this->belongsTo(TipoEdad::class, 'tipo_edad_id');
    }

    public function solicitud_hosp()
    {
        return $this->belongsTo(HospSolicitud::class, 'solicitud_hosp_id');
    }

}
