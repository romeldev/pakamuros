<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Awobaz\Compoships\Database\Eloquent\Relations\HasMany;
use Awobaz\Compoships\Database\Eloquent\Relations\HasOne;

class Atencion extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'Atenciones';
    protected $primaryKey = 'IdAtencion';

    protected $fillable = [
        //'PisoDomicilio',
        'HoraIngreso',
        'FechaIngreso',
        'IdTipoServicio',
        'IdPaciente',
        'IdAtencion',
        'IdTipoCondicionALEstab',
        'FechaEgresoAdministrativo',
        'IdCamaEgreso',
        'IdCamaIngreso',
        'IdServicioEgreso',
        'IdTipoAlta',
        'IdCondicionAlta',
        'IdTipoEdad',
        'IdOrigenAtencion',
        'IdDestinoAtencion',
        'HoraEgresoAdministrativo',
        'IdTipoCondicionAlServicio',
        'HoraEgreso',
        'FechaEgreso',
        'IdMedicoEgreso',
        'Edad',
        'IdEspecialidadMedico',
        'IdMedicoIngreso',
        'IdServicioIngreso',
        'IdTipoGravedad',
        'IdCuentaAtencion',
        //'IdComprobantePago',
        'IdFormaPago',
        'idFuenteFinanciamiento',
        'IdEstadoAtencion',
        'EsPacienteExterno',
        'idSunasaPacienteHistorico'
        //'RecomendacionesyTratamiento',
        //'Pronostico',
        //'EnfermedadActual'
    ];

    protected $casts = [
        'FechaIngreso' => 'datetime',
        'FechaEgresoAdministrativo' => 'datetime',
        'FechaEgreso' => 'datetime',
    ];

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
}