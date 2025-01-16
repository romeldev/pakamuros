<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use Modules\Refcon\Models\Maestro\Medicamento;
use Modules\Refcon\Models\Maestro\Unidad;

class SolicitudTratamiento extends ModelBase {

    protected $table = 'RefSolicitudesTratamientos';

    protected $primaryKey = 'IdSolicitudTratamiento';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'Numero',
        'Codigo',
        'Cantidad',
        'Frecuencia',
        'Periodo',
        'CodigoUnidad',
        'CodigoDx',
        'NumeroDx',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'Numero' => 'integer',
        'Cantidad' => 'integer',
        'Periodo' => 'integer',
        'NumeroDx' => 'integer',
    ];

    public function medicamento()
    {
        return $this->hasOne(Medicamento::class, 'Codigo', 'Codigo')->withDefault();
    }

    public function unidad()
    {
        return $this->belongsTo(Unidad::class, 'CodigoUnidad', 'Codigo')->withDefault();
    }
}