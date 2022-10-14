<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\FuenteFinanciamiento;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Awobaz\Compoships\Database\Eloquent\Relations\HasMany;
use Awobaz\Compoships\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Atencion extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'Atenciones';
    protected $primaryKey = 'IdAtencion';

    protected $fillable = [
        'IdPaciente',
        'Edad',
        'FechaIngreso',
        'HoraIngreso',
        'IdDestinoAtencion',
        'IdTipoCondicionAlServicio',
        'IdTipoCondicionALEstab',
        'IdServicioIngreso',
        'IdMedicoIngreso',
        'IdEspecialidadMedico',
        'IdMedicoEgreso',
        'FechaEgreso',
        'HoraEgreso',
        'IdOrigenAtencion',
        'FechaEgresoAdministrativo',
        'HoraEgresoAdministrativo',
        'IdCondicionAlta',
        'IdTipoAlta',
        'IdServicioEgreso',
        'IdCamaIngreso',
        'IdCamaEgreso',
        'IdTipoGravedad',
        'IdTipoEdad',
        'IdCuentaAtencion',
        'IdTipoServicio',
        'IdFormaPago',
        'idFuenteFinanciamiento',
        'idEstadoAtencion',
        'EsPacienteExterno',
        'idSunasaPacienteHistorico',
        'FyHInicioI',
        'FyHFinal',
        'idCondicionMaterna',
    ];

    protected $casts = [
        'FechaIngreso' => 'datetime',
        'FechaEgresoAdministrativo' => 'datetime',
        'FechaEgreso' => 'datetime',

        'IdPaciente' => 'integer',

        'IdDestinoAtencion' => 'integer',
        'IdTipoCondicionAlServicio' => 'integer',
        'IdTipoCondicionALEstab' => 'integer',
        'IdServicioIngreso' => 'integer',
        'IdMedicoIngreso' => 'integer',
        'IdEspecialidadMedico' => 'integer',
        'IdMedicoEgreso' => 'integer',

        'IdOrigenAtencion' => 'integer',

        'IdCondicionAlta' => 'integer',
        'IdTipoAlta' => 'integer',
        'IdServicioEgreso' => 'integer',
        'IdCamaIngreso' => 'integer',
        'IdCamaEgreso' => 'integer',
        'IdTipoGravedad' => 'integer',
        'IdTipoEdad' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'IdTipoServicio' => 'integer',
        'IdFormaPago' => 'integer',
        'idFuenteFinanciamiento' => 'integer',
        'idEstadoAtencion' => 'integer',

        'idSunasaPacienteHistorico' => 'integer',
        'idCondicionMaterna' => 'integer',
    ];

    public function solicitudesProcedimientos()
    {
        return $this->hasMany(SolicitudProcedimiento::class, 'IdCuenta', 'IdCuentaAtencion');
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function recetaGrupos()
    {
        return $this->recetas()->with(['servicio', 'medico.empleado'])
        ->groupBy('idMedicoReceta')
        ->groupBy('idCuentaAtencion')
        ->groupBy('idServicioReceta')
        ->groupBy('FechaReceta')
        ->select(
            'idMedicoReceta',
            'idCuentaAtencion',
            'idServicioReceta',
            'FechaReceta'
        )
        ->orderBy('FechaReceta', 'desc')
        ->get();
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdFormaPago', 'IdTipoFinanciamiento');
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }

    public function datosAdicionales()
    {
        return $this->hasOne(AtencionDatosAdicionales::class, 'idAtencion', 'IdAtencion');
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function cuentaAtencion(): BelongsTo
    {
        return $this->belongsTo(CuentaAtencion::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function historiaSolicitada(): HasOne
    {
        return $this->hasOne(HistoriaSolicitada::class, 'IdAtencion', 'IdAtencion');
    }

    public function atencionEmergencia(): HasOne
    {
        return $this->hasOne(AtencionEmergencia::class, 'IdAtencion', 'IdAtencion');
    }

    public function atencionDiagnosticos(): HasMany
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion');
    }

    // @alias
    public function diagnosticos(): HasMany
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion');
    }

    // @alias
    public function nacimientos(): HasMany
    {
        return $this->hasMany(AtencionNacimiento::class, 'IdAtencion', 'IdAtencion');
    }

    public function factOrdenServicio()
    {
        return $this->hasOne(FactOrdenServicio::class, ['IdPaciente', 'IdCuentaAtencion'], ['IdPaciente', 'IdCuentaAtencion']);
    }

    public function medicoIngreso()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoIngreso', 'IdMedico');
    }

    public function servicioIngreso()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioIngreso', 'IdServicio');
    }

    public function servicioEgreso()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioEgreso', 'IdServicio');
    }

    public function estancias(): HasMany
    {
        return $this->hasMany(EstanciaHospitalaria::class, 'IdAtencion', 'IdAtencion');
    }

    public function ultimaEstancia()
    {
        return $this->hasOne(EstanciaHospitalaria::class, 'IdAtencion', 'IdAtencion')->latest('Secuencia');
    }

    public function getFechaHoraIngresoAttribute()
    {
        $fechaHora = Carbon::parse($this->FechaIngreso->format('d-m-Y').' '.$this->HoraIngreso);
        return $fechaHora;
    }

}
