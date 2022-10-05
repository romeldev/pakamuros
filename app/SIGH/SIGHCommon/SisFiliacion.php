<?php

namespace App\SIGH\SIGHCommon;

class SisFiliacion extends ModelEXT {

    protected $table = 'SisFiliaciones';
    protected $primaryKey = 'idSiasis';

    protected $fillable = [
        'idSiasis',
        'Codigo',
        'AfiliacionDisa',
        'AfiliacionTipoFormato',
        'AfiliacionNroFormato',
        'AfiliacionNroIntegrante',
        'DocumentoTipo',
        'CodigoEstablAdscripcion',
        'AfiliacionFecha',
        'Paterno',
        'Materno',
        'Pnombre',
        'Onombres',
        'Genero',
        'Fnacimiento',
        'IdDistritoDomicilio',
        'Estado',
        'Fbaja',
        'DocumentoNumero',
        'MotivoBaja',
        'FbajaOK',
        'canal',
    ];

    protected $casts = [
        'AfiliacionFecha' => 'date',
        'Fnacimiento' => 'date',
    ];
}
