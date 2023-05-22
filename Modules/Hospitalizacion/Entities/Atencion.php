<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class Atencion extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Atenciones";
    public $timestamps = false;
    protected $primaryKey = "IdAtencion";
    public $incrementing = true;
    protected $appends = ['servicio_nombre'];

    protected $fillable = [
        "IdAtencion",
        "IdPaciente",
        "Edad",
        "FechaIngreso",
        "HoraIngreso",
        "IdDestinoAtencion",
        "IdTipoCondicionAlServicio",
        "IdTipoCondicionALEstab",
        "IdServicioIngreso",
        "IdMedicoIngreso",
        "IdEspecialidadMedico",
        "IdMedicoEgreso",
        "FechaEgreso",
        "HoraEgreso",
        "IdOrigenAtencion",
        "FechaEgresoAdministrativo",
        "HoraEgresoAdministrativo",
        "IdCondicionAlta",
        "IdTipoAlta",
        "IdServicioEgreso",
        "IdCamaIngreso",
        "IdCamaEgreso",
        "IdTipoGravedad",
        "IdTipoEdad",
        "IdCuentaAtencion",
        "IdTipoServicio",
        "IdFormaPago",
        "idFuenteFinanciamiento",
        "idEstadoAtencion",
        "EsPacienteExterno",
        "idSunasaPacienteHistorico",
        "EpsPorcentaje",
        "horaInicioAtencion",
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function dato()
    {
        return $this->hasOne(AtencionDatoAdicional::class, 'IdAtencion', 'IdAtencion');
    }

    public function estancias()
    {
        return $this->hasMany(AtencionEstanciaHospitalaria::class, 'IdAtencion', 'IdAtencion');
    }

    public function servicio_ingreso()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioIngreso', 'IdServicio');
    }

    public function servicio_egreso()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioEgreso', 'IdServicio');
    }

    public function getServicioNombreAttribute()
    {
        $servicio = $this->servicio_ingreso;
        return ($servicio)?$servicio->Nombre:'';
    }

    public static function getNumerosAtencion($IdPaciente)
    {
        return Atencion::where('IdPaciente', $IdPaciente)->pluck('IdAtencion')->toArray();
    }



}
