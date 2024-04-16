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
        'Numero',
        'IdEstado',
        'IdEstabOrigen',
        'IdEstabDestino',
        'IdServicioOrigen',
        'IdServicioDestino',
        'FechaHora',
        'IdTipoAtencion',
        'IdTipoEnvio',
        'IdTipoRegistro',
        'IdEspecialidad',
        'IdCondicionPaciente',
        'IdMotivoSolicitud',
        'DetalleMotivo',
        'Notas',
        'DescServicioOrigen',
        'DescServicioDestino',
        'Estado',
        'IdSolicitudRefcon',
        'ResEnvio',
        'ResConsulta',
        'FechaEnvio',
        'FechaConsulta',

        'IdAtencion',
        'IdRefcon',
    ];

    protected $casts = [
        'IdEstado' => 'integer',
        'IdEstabOrigen' => 'integer',
        'IdEstabDestino' => 'integer',
        // 'IdServicioOrigen' => 'integer',
        // 'IdServicioDestino' => 'integer',
        'FechaHora' => 'datetime',
        'IdTipoAtencion' => 'integer',
        'IdTipoEnvio' => 'integer',
        'IdTipoRegistro' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdCondicionPaciente' => 'integer',
        'IdMotivoSolicitud' => 'integer',
        'ResEnvio' => 'array',
        'ResConsulta' => 'array',
        'FechaEnvio' => 'datetime',
        'FechaConsulta' => 'datetime',
        
        'IdAtencion' => 'integer',
        'IdRefcon' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function cita()
    {
        return $this->hasOne(SolicitudCita::class, 'IdSolicitud', 'IdSolicitud')->withDefault();
    }

    public function paciente()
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

    public function condicionPaciente()
    {
        return $this->belongsTo(CondicionPaciente::class, 'IdCondicionPaciente', 'IdCondicionPaciente')->withDefault();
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
        return $this->belongsTo(MotivoSolicitud::class, 'IdMotivoSolicitud', 'IdMotivoSolicitud')->withDefault();
    }
}

