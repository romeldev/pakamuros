<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\SISPRO\Traits\ReferenciaBuilder;

class Solicitud extends ModelBase {

    use ReferenciaBuilder;

    protected $table = 'RefSolicitudes';

    protected $primaryKey = 'IdSolicitud';

    public $timestamps = false;

    const TIPO_REFERENCIA = 'R';

    const TIPO_CONTRAREFERENCIA = 'C';

    protected $fillable = [
        'Tipo',
        'IdReferencia',
        'NroReferencia',
        'IdContrareferencia',
        'NroContrareferencia',
        'IdEstado',
        'IdEstabOrigen',
        'IdEstabDestino',
        'IdServicioOrigen',
        'IdServicioDestino',
        'IdTipoAtencion',
        'IdTipoEnvio',
        'IdTipoRegistro',
        'IdEspecialidad',
        'IdCondicionPacienteRef',
        'IdCondicionPacienteCon',
        'NotasObs',
        'Recomendaciones',
        'DescServicioOrigen',
        'DescServicioDestino',
        'IdSolicitudRefcon',
        'ResEnvio',
        'ResConsulta',

        'IdAtencion',
        'IdRefcon',

        'IdMotivoReferencia',
        'MotivoReferenciaObs',

        'IdCalificacionReferencia',
        'CalificacionReferenciaComentario',

        'FechaCreacion',
        'FechaEnvio',
        'FechaAceptacion',
        'FechaConsulta',
        'FechaRegistro',
    ];

    protected $casts = [
        'IdReferencia' => 'integer',
        'IdContrareferencia' => 'integer',
        'IdEstado' => 'integer',
        'IdEstabOrigen' => 'integer',
        'IdEstabDestino' => 'integer',
        // 'IdServicioOrigen' => 'integer',
        // 'IdServicioDestino' => 'integer',
        'IdTipoAtencion' => 'integer',
        'IdTipoEnvio' => 'integer',
        'IdTipoRegistro' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdCondicionPacienteRef' => 'integer',
        'IdCondicionPacienteCon' => 'integer',
        'ResEnvio' => 'array',
        'ResConsulta' => 'array',
        
        'IdAtencion' => 'integer',
        'IdRefcon' => 'integer',

        'IdMotivoReferencia' => 'integer',
        'IdCalificacionReferencia' => 'integer',

        'FechaCreacion' => 'datetime',
        'FechaEnvio' => 'datetime',
        'FechaAceptacion' => 'datetime',
        'FechaConsulta' => 'datetime',
        'FechaRegistro' => 'datetime',
    ];


    // public function referencia()
    // {
    //     return $this->belongsTo(Referencia::class, 'IdReferencia', 'IdReferencia')->withDefault();
    // }

    // public function contrareferencia()
    // {
    //     return $this->belongsTo(Referencia::class, 'IdContrareferencia', 'IdContrareferencia')->withDefault();
    // }

    public function estado()
    {
        return $this->belongsTo(EstadoSolicitud::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function calificacionReferencia()
    {
        return $this->hasOne(CalificacionReferencia::class, 'IdCalificacionReferencia', 'IdCalificacionReferencia')->withDefault();
    }

    public function solicitudCita()
    {
        return $this->hasOne(SolicitudCita::class, 'IdSolicitud', 'IdSolicitud')->withDefault();
    }

    public function solicitudPaciente()
    {
        return $this->hasOne(SolicitudPaciente::class, 'IdSolicitud', 'IdSolicitud')->withDefault();
    }

    public function solicitudDiagnosticos()
    {
        return $this->hasMany(SolicitudDiagnostico::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function solicitudTratamientos()
    {
        return $this->hasMany(SolicitudTratamiento::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function solicitudProcedimientos()
    {
        return $this->hasMany(SolicitudProcedimiento::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function solicitudResponsables()
    {
        return $this->hasMany(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function solicitudTransportes()
    {
        return $this->hasMany(SolicitudTransporte::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(CatalogoDiagnostico::class, SolicitudDiagnostico::class, 'IdSolicitud', 'Codigo', 'IdSolicitud', 'CodigoSinPto')
            ->withPivot('IdTipoDx', 'NumeroDx')
        ;
    }

    public function tratamientos()
    {
        return $this->belongsToMany(CatalogoMedicamento::class, SolicitudTratamiento::class, 'IdSolicitud', 'Codigo', 'IdSolicitud', 'Codigo');
    }

    public function procedimientos()
    {
        return $this->belongsToMany(CatalogoServicio::class, SolicitudProcedimiento::class, 'IdSolicitud', 'Codigo', 'IdSolicitud', 'Codigo');
    }

    public function transportes()
    {
        return $this->belongsToMany(TipoTransporte::class, SolicitudTransporte::class, 'IdSolicitud', 'IdTipoTransporte', 'IdSolicitud', 'IdTipoTransporte');
    }

    public function responsableSolicitud()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_REFERENCIA)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_REFERENCIA,
            ]);
    }

    public function responsableEstab()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_ESTABL)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_ESTABL,
            ]);
    }

    public function responsableAcompania()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_ACOMPANIA)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_ACOMPANIA,
            ]);
    }

    public function estabDestino()
    {
        return $this->belongsTo(Establecimiento::class, 'IdEstabDestino', 'IdEstablecimiento')->withDefault();
    }

    public function estabOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'IdEstabOrigen', 'IdEstablecimiento')->withDefault();
    }

    public function estadoSolicitud()
    {
        return $this->belongsTo(EstadoSolicitud::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }

    public function condicionPacienteRef()
    {
        return $this->belongsTo(CondicionPacienteRef::class, 'IdCondicionPacienteRef', 'IdCondicionPacienteRef')->withDefault();
    }

    public function condicionPacienteCon()
    {
        return $this->belongsTo(CondicionPacienteCon::class, 'IdCondicionPacienteCon', 'IdCondicionPacienteCon')->withDefault();
    }

    public function tipoRegistro()
    {
        return $this->belongsTo(TipoRegistro::class, 'IdTipoRegistro', 'IdTipoRegistro')->withDefault();
    }

    public function tipoEnvio()
    {
        return $this->belongsTo(TipoEnvio::class, 'IdTipoEnvio', 'IdTipoEnvio')->withDefault();
    }

    public function tipoAtencion()
    {
        return $this->belongsTo(TipoAtencion::class, 'IdTipoAtencion', 'IdTipoAtencion')->withDefault();
    }

    public function motivoSolicitud()
    {
        return $this->belongsTo(MotivoSolicitud::class, 'IdMotivoReferencia', 'IdMotivoReferencia')->withDefault();
    }

    public function getEdadDetailAttribute()
    {
        $fechaNac = $this->SolicitudPaciente->FechaNacimiento;
        $fechaSol = $this->FechaRegistro;
        $diff = $fechaNac->diff($fechaSol);
        $edadText = '';
        if ($diff->y > 0) {
            $edadText .= $diff->y . ' Año(s) ';
        }
        if ($diff->m > 0) {
            $edadText .= $diff->m . ' Mes(es) ';
        }
        if ($diff->d > 0) {
            $edadText .= $diff->d . ' día(s) ';
        }
        return trim($edadText);
    }

    public function saveTransportes($data)
    {
        $data = is_array($data) ? $data : [$data];
        $this->Transportes()->sync($data);
    }

    public function saveCita($data)
    {
        $this->SolicitudCita->IdSiaSis = $data['IdSiaSis'];
        $this->SolicitudCita->IdFinanciador = $data['IdFinanciador'];
        $this->SolicitudCita->IdTipoSeguro = $data['IdTipoSeguro'];
        $this->SolicitudCita->NroSeguro = $data['NroSeguro'];
        $this->SolicitudCita->FechaVenceSeguro = $data['FechaVenceSeguro'];

        if($this->Tipo=='R'){
            $this->SolicitudCita->ResumenAnamnesis = $data['ResumenAnamnesis']?? null;
            $this->SolicitudCita->ResumenExamenFisico = $data['ResumenExamenFisico']?? null;
            $this->SolicitudCita->Temperatura = $data['Temperatura']?? null;
            $this->SolicitudCita->Peso = $data['Peso']?? null;
            $this->SolicitudCita->Talla = $data['Talla']?? null;
            $this->SolicitudCita->Presion = $data['Presion']?? null;
            $this->SolicitudCita->FrecuenciaCardiaca = $data['FrecuenciaCardiaca']?? null;
            $this->SolicitudCita->FrecuenciaRespiratoria = $data['FrecuenciaRespiratoria']?? null;
        }

        $this->SolicitudCita->save();
    }

    public function savePaciente($data)
    {
        $this->SolicitudPaciente->IdPaciente = $data['IdPaciente'];
        $this->SolicitudPaciente->IdTipoDocumento = $data['IdTipoDocumento'];
        $this->SolicitudPaciente->NroDocumento = $data['NroDocumento'];
        $this->SolicitudPaciente->NroHistoria = $data['NroHistoria'];
        $this->SolicitudPaciente->ApellidoMaterno = $data['ApellidoMaterno'];
        $this->SolicitudPaciente->ApellidoPaterno = $data['ApellidoPaterno'];
        $this->SolicitudPaciente->Nombres = $data['Nombres'];
        $this->SolicitudPaciente->IdTipoSexo = $data['IdTipoSexo'];
        $this->SolicitudPaciente->FechaNacimiento = $data['FechaNacimiento'];
        $this->SolicitudPaciente->Direccion = $data['Direccion'];
        $this->SolicitudPaciente->IdDistritoActual = $data['IdDistritoActual'];
        $this->SolicitudPaciente->IdDistritoReniec = $data['IdDistritoReniec'];
        $this->SolicitudPaciente->Celular = $data['Celular'];
        $this->SolicitudPaciente->save();
    }

    public function saveDiagnosticos($data)
    {
        $data = collect($data)->mapWithKeys(function ($row, $key) {
            return [
                $row['Codigo'] => [
                    'IdTipoDx' => $row['IdTipoDx'],
                    'NumeroDx' => $key+1,
                ]
            ];
        })->toArray();
        $this->Diagnosticos()->sync($data);
    }

    public function saveTratamientos($data)
    {
        $diagnosticos = $this->SolicitudDiagnosticos;
        $data = collect($data)->mapWithKeys(function ($row, $key) use($diagnosticos) {
            $dx = $diagnosticos->where('Codigo', $row['CodigoDx'])->first();
            return [
                $row['Codigo'] => [
                    'Numero' => $key+1,
                    'Cantidad' => $row['Cantidad'],
                    'Frecuencia' => $row['Frecuencia'],
                    'Periodo' => $row['Periodo'],
                    'IdUnidadTiempo' => $row['IdUnidadTiempo'],
                    'CodigoDx' => $dx->Codigo,
                    'NumeroDx' => $dx->NumeroDx,
                ]
            ];
        })->toArray();
        $this->Tratamientos()->sync($data);
    }
}

