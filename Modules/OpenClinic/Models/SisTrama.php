<?php

namespace Modules\OpenClinic\Models;

use App\Models\ModelOpenClinic;

class SisTrama extends ModelOpenClinic {

    protected $table = 'sis_tramas';

    protected $primaryKey =  'SIS_ID';

    protected $fillable = [
        'SIS_ID',
        'SIS_PERIODO',
        'SIS_MES',
        'SIS_CORRELATIVO',
        'SIS_NOMBRE_PAQUETE',
        'SIS_VERSION_TRAMA',
        'SIS_CANTIDAD_ATE',
        'SIS_CANTIDAD_SMI',
        'SIS_CANTIDAD_DIA',
        'SIS_CANTIDAD_MED',
        'SIS_CANTIDAD_INS',
        'SIS_CANTIDAD_PRO',
        'SIS_CANTIDAD_SER',
        'SIS_CANTIDAD_RN',
        'SIS_APP',
        'SIS_VERSION_APP',
        'SIS_VERSION_ENVIO',
        'SIS_TIPO_DOCUMENTO',
        'SIS_NUMERO_DOCUMENTO',
        'SIS_ESTADO',
        'SIS_VERSION',
        'SIS_CANTIDAD_OBSERVADO',
        'SIS_CANTIDAD_EXITO',
        'SIS_USUARIO_OC',
    ];

    protected $casts = [
        'SIS_ID' => 'integer',
        'SIS_MES' => 'integer',
        'SIS_CORRELATIVO' => 'integer',
        'SIS_CANTIDAD_ATE' => 'integer',
        'SIS_CANTIDAD_SMI' => 'integer',
        'SIS_CANTIDAD_DIA' => 'integer',
        'SIS_CANTIDAD_MED' => 'integer',
        'SIS_CANTIDAD_INS' => 'integer',
        'SIS_CANTIDAD_PRO' => 'integer',
        'SIS_CANTIDAD_SER' => 'integer',
        'SIS_CANTIDAD_RN' => 'integer',
        'SIS_VERSION' => 'integer',
        'SIS_CANTIDAD_OBSERVADO' => 'integer',
        'SIS_CANTIDAD_EXITO' => 'integer',
        'SIS_USUARIO_OC' => 'integer',
    ];
}
