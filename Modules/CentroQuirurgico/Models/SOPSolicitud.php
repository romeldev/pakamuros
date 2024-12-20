<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\Configuracion\FactCatalogoServicios;
use App\Models\Admision\TipoEdad;
use App\Models\Atencion;
use App\Models\Paciente;
use App\Models\Servicio;
use App\Models\Sis\SeguroSis;
use App\Models\Diagnostico;
use App\Models\SisFiliacion;
use App\SIGH\Models\Common\Atencion as AtencionMaster;
use App\User;
use Illuminate\Database\Eloquent\Model;

class SOPSolicitud extends Model
{

    protected $dateFormat = "d-m-Y H:i:s";
    protected $table = 'cqx_solicitud_sala_operaciones';

    protected $fillable = [
        'usuario_id',
        'especialista_id',
        'asistente_id',
        'paciente_id',
        'servicio_id',
        'atencion_id',
        'solicitud_hosp_id',
        'tipo_edad_id',
        'IdSiaSis',
        'edad',
        'es_emergencia',
        'tiempo_operatorio',
        'fecha_estimada_qx',
        'hemoglobina',
        'grupo_sanguineo',
        'factor_rh',
        'observacion',
        'consecuencias_no_trat',
        'estado_id'
        // 'complicaciones',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'es_emergencia'   => 'boolean',
        'tipo_solicitud'  => 'boolean',
        'usuario_id'      => 'integer',
        'especialista_id' => 'integer',
        'asistente_id'    => 'integer',
        'paciente_id'     => 'integer',
        'servicio_id'     => 'integer',
        'atencion_id'     => 'integer',
        'tipo_edad_id'    => 'integer',
        'orden_hosp_id'   => 'integer',
        'fecha_estimada_qx' => 'datetime',
    ];

    // public function setTiempoOperatorioAttribute($value)
    // {
    //     //convert time to integer
    //     $parts = explode(':', $value);
    //     $value = (int) $parts[0] * 60 + (int) $parts[1];
    //     $this->attributes['tiempo_operatorio'] = $value;
    // }

    // public function getTiempoOperatorioAttribute($value)
    // {
    //     //convert integer to time
    //     $hours = floor($value / 60);
    //     $minutes = ($value % 60);
    //     return sprintf("%02d:%02d", $hours, $minutes);
    // }

    public function getTipoCirugiaAttribute()
    {
        if($this->es_emergencia===true){
            return 'EMER';
        }

        if($this->es_emergencia===false){
            return 'ELECT';
        }

        if($this->es_emergencia===null){
            return 'DIAP';
        }
    }

    public function programacion()
    {
        return $this->hasOne(Programacion::class, 'IdSolicitudSop', 'id')->withDefault();
    }

    public function getEdadTextAttribute()
    {
        return $this->edad . ' ' . needle($this->tipo_edad)->Descripcion;
    }

    public function getCamaTextAttribute()
    {
        return isset($this->cama_sgh) ? trim(implode('-', [
            "CAMA " . $this->cama_sgh->Codigo,
            $this->cama_sgh->servicioUbicacionActual->Nombre,
        ])) : $this->cama;
    }

    public function setTiempoOperatorioAttribute($value)
    {
        //confer hours to minutes
        $this->attributes['tiempo_operatorio'] = (float) $value * 60;
    }

    public function getTiempoOperatorioAttribute($value)
    {
        return (float) $value / 60;
    }

    public function atencionMaster()
    {
        return $this->belongsTo(AtencionMaster::class, 'atencion_id', 'IdAtencion')->withDefault();
    }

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

    public function servicio_destino()
    {
        return $this->belongsTo(Servicio::class, 'serv_dest_id');
    }

    public function diagnosticos()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(Diagnostico::class, $database . '.dbo.cqx_diagnostico_solicitud_sala_operacion', 'solicitud_id', 'diagnostico_id');
    }

    public function complicacionesMany()
    {
        return $this->belongsToMany(Complicacion::class, 'cqx_complicacion_solicitud_sala_operacion', 'solicitud_id', 'complicacion_id');
    }

    public function consecuenciasNotratamiento()
    {
        return $this->belongsToMany(ConsecuenciaNotratamiento::class, 'cqx_consecuencias_notratamiento_ssop', 'solicitud_id', 'consecuencia_id');
    }

    public function comorbilidades()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(Diagnostico::class, $database . '.dbo.cqx_comorbilidad_solicitud_sala_operacion', 'solicitud_id', 'diagnostico_id');
    }

    public function tratamientos_alt()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(FactCatalogoServicios::class, $database . '.dbo.cqx_tratamientos_alt_solicitud_sala_operacion', 'solicitud_id', 'producto_id')
            ->withPivot('tipo', 'CodigoCIE10');
    }

    public function intervencionesPivot()
    {
        return $this->hasMany(IntervencionSSOP::class, 'solicitud_id');
    }

    public function especialista()
    {
        return $this->belongsTo(User::class, 'especialista_id');
    }

    // public function asistente()
    // {
    //     return $this->belongsTo(User::class, 'asistente_id');
    // }

    public function asistentes()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(User::class, $database . '.dbo.cqx_asistente_solicitud_sala_operacion', 'solicitud_id', 'asistente_id');
    }

    public function tipo_edad()
    {
        return $this->belongsTo(TipoEdad::class, 'tipo_edad_id');
    }

    public function seguroSis()
    {
        return $this->belongsTo(SeguroSis::class, 'IdSiaSis', 'idNumReg');
    }

    public function sisFiliacion()
    {
        return $this->belongsTo(SisFiliacion::class, 'IdSiaSis', 'idSiaSis');
    }

    public function estado(){
        return $this->belongsTo(SOPSEstado::class, 'estado_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
