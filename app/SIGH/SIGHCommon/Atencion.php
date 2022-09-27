<?php

namespace App\SIGH\SIGHCommon;

use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Awobaz\Compoships\Database\Eloquent\Relations\HasMany;
use Awobaz\Compoships\Database\Eloquent\Relations\HasOne;

// use Illuminate\Database\Eloquent\Relations\BelongsTo;
// use Illuminate\Database\Eloquent\Relations\HasMany;
// use Illuminate\Database\Eloquent\Relations\HasOne;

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

    public function insertar()
    {
        $data = [
            'HoraIngreso' => $this->HoraIngreso,
            'FechaIngreso' => $this->FechaIngreso,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdPaciente' => $this->IdPaciente,
            'IdTipoCondicionALEstab' => $this->IdTipoCondicionALEstab,
            'FechaEgresoAdministrativo' => $this->FechaEgresoAdministrativo,
            'IdCamaEgreso' => $this->IdCamaEgreso,
            'IdCamaIngreso' => $this->IdCamaIngreso,
            'IdServicioEgreso' => $this->IdServicioEgreso,
            'IdTipoAlta' => $this->IdTipoAlta,
            'IdCondicionAlta' => $this->IdCondicionAlta,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdDestinoAtencion' => $this->IdDestinoAtencion,
            'HoraEgresoAdministrativo' => $this->HoraEgresoAdministrativo,
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio,
            'HoraEgreso' => $this->HoraEgreso,
            'FechaEgreso' => $this->FechaEgreso,
            'IdMedicoEgreso' => $this->IdMedicoEgreso,
            'Edad' => $this->Edad,
            'IdEspecialidadMedico' => $this->IdEspecialidadMedico,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdFormaPago' => $this->IdFormaPago,
            'idFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdEstadoAtencion' => $this->IdEstadoAtencion,
            'EsPacienteExterno' => $this->EsPacienteExterno,
            'idSunasaPacienteHistorico' => $this->idSunasaPacienteHistorico,
            // 'HoraInicioAtencion' => $this->HoraInicioAtencion,
            // 'EpsPorcentaje' => $this->EpsPorcentaje
        ];

        $atencion = Atencion::create($data);

        Auditoria::AgregarV(auth()->id(), "A", $atencion->IdAtencion, "Atenciones", 0, 'browser', "");
        return $atencion;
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

    public function atencionDiagnosticos(): HasMany
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion');
    }

    public function factOrdenServicio()
    {
        return $this->hasOne(FactOrdenServicio::class, ['IdPaciente', 'IdCuentaAtencion'], ['IdPaciente', 'IdCuentaAtencion']);
    }
}