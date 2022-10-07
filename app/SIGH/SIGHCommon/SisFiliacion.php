<?php

namespace App\SIGH\SIGHCommon;

use Carbon\Carbon;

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


    public static function registraActualiza($data): SisFiliacion
    {
        $sisFiliacion = SisFiliacion::find($data['IdNumReg'])?? new SisFiliacion();
        $sisFiliacion->idSiasis = $data['IdNumReg'];
        $sisFiliacion->Codigo = $data['Tabla'];
        $sisFiliacion->AfiliacionDisa = $data['Disa'];
        $sisFiliacion->AfiliacionTipoFormato = $data['TipoFormato'];
        $sisFiliacion->AfiliacionNroFormato = $data['NroContrato'];
        $sisFiliacion->AfiliacionNroIntegrante = null;
        $sisFiliacion->DocumentoTipo = $data['TipoDocumento'];
        $sisFiliacion->CodigoEstablAdscripcion = $data['EESS'];
        $sisFiliacion->AfiliacionFecha = Carbon::createFromFormat('Ymd', $data['FecAfiliacion'])->format('d-m-Y');    // 20211213
        $sisFiliacion->Paterno = $data['ApePaterno'];
        $sisFiliacion->Materno = $data['ApeMaterno'];
        $sisFiliacion->Pnombre = $data['Nombres'];
        $sisFiliacion->Onombres = null;
        $sisFiliacion->Genero = $data['Genero'];
        $sisFiliacion->Fnacimiento = Carbon::createFromFormat('Ymd', $data['FecNacimiento'])->format('d-m-Y');     // 19950815
        $sisFiliacion->IdDistritoDomicilio = $data['IdUbigeo'];
        $sisFiliacion->Estado = $data['Estado']=='ACTIVO';
        $sisFiliacion->Fbaja = null;
        $sisFiliacion->DocumentoNumero = $data['NroDocumento'];
        $sisFiliacion->MotivoBaja = null;
        $sisFiliacion->FbajaOK = null;
        $sisFiliacion->canal = null;
        $sisFiliacion->save();
        return $sisFiliacion;
        // "IdError" => "0"
        // "Resultado" => "DATOS EXITOSOS"
        // __"TipoDocumento" => "1"
        // __"NroDocumento" => "72918104"
        // __"ApePaterno" => "DIAZ"
        // __"ApeMaterno" => "RAMOS"
        // __"Nombres" => "ROMEL HAMMERLIN"
        // __"FecAfiliacion" => "20211213"
        // __"EESS" => "00004210"
        // "DescEESS" => "GRAL. JAEN"
        // "EESSUbigeo" => "060801"
        // "DescEESSUbigeo" => "Dpto: CAJAMARCA - Prov: JAÉN - Dist: JAÉN"
        // "Regimen" => "1"
        // "TipoSeguro" => "05"
        // "DescTipoSeguro" => "SUBSIDIADO (SIS PARA TODOS)"
        // "Contrato" => "2-72918104"
        // "FecCaducidad" => []
        // __"Estado" => "ACTIVO"
        // __"Tabla" => "7"
        // __"IdNumReg" => "17249406"
        // __"Genero" => "1"
        // __"FecNacimiento" => "19950815"
        // __"IdUbigeo" => "060801"
        // __"Disa" => "160"
        // __"TipoFormato" => "2"
        // "NroContrato" => "72918104"
        // "Correlativo" => []
        // "IdPlan" => "3"
        // "IdGrupoPoblacional" => "60"
        // "MsgConfidencial" => """
        //     Su consulta esta siendo registrada con su identificacion.
        //             Recuerde que usted es responsable por la confidencialidad de la informacion consultada, segun la Ley de Proteccion de Datos Personales.
        //     """
    }
}
