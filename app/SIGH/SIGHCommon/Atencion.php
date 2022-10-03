<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Awobaz\Compoships\Database\Eloquent\Relations\HasMany;
use Awobaz\Compoships\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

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

    public static function allEmergencia($request) {

        $query = DB::connection('sqlsrv_sigh')
        ->table('Atenciones')
        ->join('FuentesFinanciamiento', 'Atenciones.idFuenteFinanciamiento', 'FuentesFinanciamiento.IdFuenteFinanciamiento')
        ->join('Servicios', 'Atenciones.IdServicioEgreso', 'Servicios.IdServicio')
        ->join('Pacientes', 'Atenciones.IdPaciente', 'Pacientes.IdPaciente')
        ->join('TiposNumeracionHistoria', 'Pacientes.IdTipoNumeracion', 'TiposNumeracionHistoria.IdTipoNumeracion')
        ->select(
            'Atenciones.IdTipoServicio',
            'Atenciones.IdPaciente',
            'Atenciones.IdAtencion',
            'Atenciones.IdCuentaAtencion',
            'Pacientes.ApellidoPaterno',
            'Pacientes.ApellidoMaterno',
            'Pacientes.PrimerNombre',
            'Pacientes.SegundoNombre',
            'Pacientes.NroHistoriaClinica',
            'Pacientes.FechaNacimiento',
            'Atenciones.FechaIngreso',
            'Atenciones.HoraIngreso',
            'Atenciones.FechaEgreso',
            'Atenciones.HoraEgreso',
            'Servicios.Nombre AS ServicioActual',
            'Atenciones.Edad AS Edad',
            'Pacientes.IdTipoNumeracion',
            'Atenciones.IdServicioIngreso',
            'TiposNumeracionHistoria.Descripcion AS TipoNumeracion',
            'Atenciones.FechaEgresoAdministrativo',
            'Atenciones.HoraEgresoAdministrativo',
            'FuentesFinanciamiento.Descripcion AS Plan',
            'Atenciones.IdEstadoAtencion',
            'Atenciones.IdMedicoEgreso',
            'Atenciones.IdEspecialidadMedico',
        );

        $query->where('Pacientes.IdDocIdentidad', 1)
        ->whereIn('Atenciones.IdTipoServicio', [2,4])
        ->where('Atenciones.EsPacienteExterno', '<>', 1);


        if($request->IdServicio) $query->where('Atenciones.IdServicioEgreso', $request->IdServicio);
        if($request->NroDocumento) $query->where('Pacientes.NroDocumento', $request->NroDocumento);
        if($request->NroHistoria) $query->where('Pacientes.NroHistoriaClinica', $request->NroHistoria);
        if($request->Fecha) $query->whereDate('Atenciones.FechaIngreso', $request->Fecha);
        if($request->NroCuenta) $query->where('Atenciones.IdCuentaAtencion', $request->NroCuenta);


        if($request->Apellidos) {
            $Apellidos = str_replace(" ","", $request->Apellidos);
            $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$Apellidos%'");
        }

        $itemsPerPage = $request->itemsPerPage?? 10;

        $query->orderBy('Atenciones.FechaIngreso', 'desc')
            ->orderBy('Atenciones.HoraIngreso', 'desc')
            ->orderBy('Pacientes.ApellidoPaterno')
            ->orderBy('Pacientes.ApellidoMaterno')
            ->orderBy('Pacientes.PrimerNombre');



        // dd($query->toSql());


        $data = $query->paginate($itemsPerPage);
        return $data;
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
}
