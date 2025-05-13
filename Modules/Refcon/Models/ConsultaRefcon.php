<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;
use Modules\Refcon\Models\Maestro\Documento;
use Modules\Refcon\Models\Maestro\Especialidad;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Models\Maestro\Upss;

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
        'CodigoUpssOrigen',
        'CodigoUpssDestino',
        'CodigoIpressOrigen',
        'CodigoDocumento',
        'NumeroDocumento',
        'CodigoEspecialidad',
    ];

    protected $casts = [
        'IdEstado' => 'integer',
        'fechaEnvio' => 'datetime',
        'CodigoDocumento' => 'integer',
    ];


    public static function fillFromApi($data): ConsultaRefcon
    {
        $model = new self();
        $model->apiData = $data;

        // "codigoEstado" => "8"                            // OK
        // "estado" => "CONTRAREFERIDO"                     // AUTO
        // "idReferencia" => "5436140"                      // OK
        // "numeroReferencia" => "4212-01160"               // OK
        // "fechaEnvio" => "12-07-2021"                     // OK
        // "upsOrigen" => "220000"                          // OK
        // "descUpsOrigen" => "CONSULTA EXTERNA"            // AUTO
        // "upsDestino" => "220000"                         // OK
        // "descUpsDestino" => "CONSULTA EXTERNA"           // AUTO
        // "codigoEstablecimientoOrigen" => "4212"          // OK
        // "establecimientoOrigen" => "MAGLLANAL"           // AUTO
        // "tipoDocumento" => "1"                           // OK
        // "numeroDocumento" => "43758643"                  // OK
        // "codigoEspecialidad" => "1-0070"                 // OK
        // "especialidad" => "TRAUMATOLOGÍA Y ORTOPEDIA"    // AUTO

        $model->IdEstado = $data['codigoEstado'];
        $model->IdReferencia = $data['idReferencia'];
        $model->NumeroReferencia = $data['numeroReferencia'];
        $model->FechaEnvio = Carbon::createFromFormat('d-m-Y', $data['fechaEnvio']);
        $model->CodigoUpssOrigen = $data['upsOrigen'];
        $model->CodigoUpssDestino = $data['upsDestino'];
        $model->CodigoIpressOrigen = fill($data['codigoestablecimientoOrigen'] ?? $data['codigoEstablecimientoOrigen'], '0', 8);
        $model->CodigoDocumento = $data['tipoDocumento'];
        $model->NumeroDocumento = $data['numeroDocumento'];
        $model->CodigoEspecialidad = $data['codigoEspecialidad'];

        // dd([
        //     'UpssOrigen' => $model->UpssOrigen->Descripcion,
        //     'UpssDestino' => $model->UpssDestino->Descripcion,
        //     'IpressOrigen' => $model->IpressOrigen->Nombre,
        //     'Documento' => $model->Documento->Descripcion,
        //     'Especialidad' => $model->Especialidad->Descripcion,
        // ]);

        return $model;
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function upssOrigen()
    {
        return $this->belongsTo(Upss::class, 'CodigoUpssOrigen', 'Codigo')->withDefault();
    }

    public function upssDestino()
    {
        return $this->belongsTo(Upss::class, 'CodigoUpssDestino', 'Codigo')->withDefault();
    }

    public function ipressOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'CodigoIpressOrigen', 'CodigoSusalud')->withDefault();
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'CodigoEspecialidad', 'Codigo')->withDefault();
    }

    public function documento()
    {
        return $this->belongsTo(Documento::class, 'CodigoDocumento', 'Codigo')->withDefault();
    }
}