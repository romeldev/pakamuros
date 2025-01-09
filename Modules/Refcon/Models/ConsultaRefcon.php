<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;

class ConsultaRefcon extends ModelBase
{
    protected $table = 'RefConsultasRefcon';

    protected $primaryKey = 'IdConsulta';

    public $timestamps = false;

    public $apiData = [];

    protected $fillable = [
        'IdEstado',
        'IdReferencia',
        'NumeroReferencia',
        'FechaEnvio',
        'CodigoUpsOrigen',
        // 'DescUpsOrigen',
        'CodigoUpsDestino',
        // 'DescUpsDestino',
        'CodigoEstablecimientoOrigen',
        // 'EstablecimientoOrigen',
        'IdTipoDocumento',
        'NumeroDocumento',
        'CodigoEspecialidad',
        // 'Especialidad',
    ];

    protected $casts = [
        'IdEstado' => 'integer',
        'fechaEnvio' => 'datetime',
        'IdTipoDocumento' => 'integer',
    ];


    public static function fillFromApi($data): ConsultaRefcon
    {
        $model = new self();
        $model->apiData = $data;

        $model->IdEstado = (int) $data['codigoEstado'];
        // $model->estado = $data['estado'];
        $model->IdReferencia = (int) $data['idReferencia'];
        $model->NumeroReferencia = $data['numeroReferencia'];
        $model->FechaEnvio = Carbon::createFromFormat('d-m-Y', $data['fechaEnvio']);
        $model->CodigoUpsOrigen = $data['upsOrigen'];
        // $model->descUpsOrigen = $data['descUpsOrigen'];
        $model->CodigoUpsDestino = $data['upsDestino'];
        // $model->descUpsDestino = $data['descUpsDestino'];

        $model->CodigoEstabOrigen = fill($data['codigoEstablecimientoOrigen'], '0', 8);
        // $model->establecimientoOrigen = $data['establecimientoOrigen'];
        $model->IdTipoDocumento = (int) $data['tipoDocumento'];
        $model->NumeroDocumento = $data['numeroDocumento'];
        $model->CodigoEspecialidad = $data['codigoEspecialidad'];
        // $model->especialidad = $data['especialidad'];

        return $model;
    }

    public function estado()
    {
        return $this->belongsTo(EstadoSolicitud::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function upsOrigen()
    {
        return $this->belongsTo(Ups::class, 'CodigoUpsOrigen', 'Codigo')->withDefault();
    }

    public function upsDestino()
    {
        return $this->belongsTo(Ups::class, 'CodigoUpsDestino', 'Codigo')->withDefault();
    }

    public function estabOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'CodigoEstabOrigen', 'CodigoSusalud')->withDefault();
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'CodigoEspecialidad', 'Codigo')->withDefault();
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'IdTipoDocumento', 'IdTipoDocumento')->withDefault();
    }
}