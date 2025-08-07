<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Maestra\RecetaEstado;
use Modules\Common\Models\TipoRecetaAtencion;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\Caja\Models\CajaComprobantePago;

class Receta extends ModelSIGH {

    protected $table = 'SIGH.dbo.RecetaCabecera';

    protected $primaryKey = 'idReceta';

    const ESTADO_ANULADO = 0;
    const ESTADO_REGISTRO = 1;
    const ESTADO_DESPACHO = 2;
    const ESTADO_BOLETA = 3;

    const RECETA_DOSIS_UNITARIA = 1;
    const RECETA_UNICA_ESTANDARIZADA = 2;
    const RECETA_RAPIDA = 3;
    const RECETA_SOLICITUD_DISPOSITIVOS= 4;
    const RECETA_ESPECIAL= 5;

    protected $fillable = [
        'IdPuntoCarga',
        'FechaReceta',
        'idCuentaAtencion',
        'idServicioReceta',
        'idEstado',
        'DocumentoDespacho',
        'idComprobantePago',
        'idMedicoReceta',
        'fechaVigencia',

        'IdEvolucion',
        'SecuenciaEstancia',
        'IdAtencion', // no necesario
        //'RecetaInterna',
        'IdTipoRecetaAtencion',
        'IdUsuarioCrea',
        'IdOrdenProcedimiento', // modulo procedimientos
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
        'idServicioReceta' => 'integer',
        'idEstado' => 'integer',
        'IdPuntoCarga' => 'integer',
        'idEstado' => 'integer',
        'idMedicoReceta' => 'integer',
        'FechaReceta' => 'datetime',
        'fechaVigencia' => 'datetime',
        'IdVisitaMedica' => 'integer',

        'IdEvolucion' => 'integer',
        'SecuenciaEstancia' => 'integer',
        'IdAtencion' => 'integer',
        //'RecetaInterna' => 'boolean',
        'IdTipoRecetaAtencion' => 'integer',
        'IdUsuarioCrea' => 'integer',
        'IdOrdenProcedimiento' => 'integer',
    ];

    public static function puntos(): array
    {
        return [
            'rayos' => 21,
            'ecografiaO' => 23,
            'ecografiaG' => 20,
            'tomografia' => 22,
            'anatomia' => 3,
            'patologia' => 2,
            'banco' => 11,
        ];
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idServicioReceta', 'IdServicio')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'idMedicoReceta', 'IdMedico')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(RecetaEstado::class, 'idEstado', 'idEstado')->withDefault();
    }

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'IdPuntoCarga', 'IdPuntoCarga')->withDefault();
    }

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function detalles()
    {
        return $this->hasMany(RecetaDetalle::class, 'idReceta', 'idReceta');
    }

    public function diagnosticos()
    {
        return $this->hasManyThrough(
            Diagnostico::class,
            RecetaDetalle::class,
            'idReceta',
            'IdDiagnostico',
            'idReceta',
            'idDiagnostico'
        )->distinct();
    }

    // paciente atravez de la tabla atencion
    public function paciente()
    {
        return $this->hasOneThrough(
            Paciente::class,
            Atencion::class,
            'IdCuentaAtencion',
            'IdPaciente',
            'idCuentaAtencion',
            'IdPaciente'
        );
    }

    public function ordenLab()
    {
        return $this->hasOne(Orden::class, 'IdReceta', 'idReceta')->withDefault();
    }

    public function comprobantePago()
    {
        return $this->hasOne(CajaComprobantePago::class, 'IdReceta', 'idReceta')->withDefault();
    }

    public function tipoRecetaAtencion()
    {
        return $this->belongsTo(TipoRecetaAtencion::class, 'IdTipoRecetaAtencion', 'Id');
    }

    public function usuarioCrea()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioCrea', 'IdEmpleado');
    }

}
