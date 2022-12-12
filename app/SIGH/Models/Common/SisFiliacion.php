<?php

namespace App\SIGH\Models\Common;

use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;

class SisFiliacion extends ModelEXT {

    protected $table = 'SisFiliaciones';

    protected $primaryKey = 'idSiasis';

    // protected $dateFormat = 'Y-m-d H:i';
    protected $dateFormat = 'd-m-Y';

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

    public function distritoDomicilio()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoDomicilio', 'IdDistrito')->withDefault();
    }

    public function establecimiento()
    {
        return $this->belongsTo(Establecimiento::class, 'CodigoEstablAdscripcion', 'Codigo')->withDefault();
    }

    public static function buscarPorPaciente($primerNombre, $segundoNombre, $apellidoPaterno, $apellidoMaterno, $fechaNacimiento): ?SisFiliacion
    {
        $nombres = trim(implode(' ', [$primerNombre, $segundoNombre]));
        $filiacion = SisFiliacion::query()
        ->where('Paterno', $apellidoPaterno)
        ->where('Materno', $apellidoMaterno)
        ->where('Pnombre', $nombres)
        ->whereDate('Fnacimiento', $fechaNacimiento)
        ->first();

        return $filiacion;
    }

    public static function registraActualizaOld($asegurado)
    {
        $oAsegurado = SisFiliacion::find($asegurado[0]) ?? new SisFiliacion();
        $oAsegurado->idSiasis = $asegurado[0];
        $oAsegurado->Codigo = $asegurado[1];
        $oAsegurado->AfiliacionDisa = $asegurado[2];
        $oAsegurado->AfiliacionTipoFormato = $asegurado[3];
        $oAsegurado->AfiliacionNroFormato = $asegurado[4];
        $oAsegurado->AfiliacionNroIntegrante = strlen($asegurado[5]) == 0 ? null : $asegurado[5];
        $oAsegurado->DocumentoTipo = $asegurado[6];
        // $oAsegurado->CodigoEstablAdscripcion = $asegurado[7];
        $oAsegurado->CodigoEstablAdscripcion = substr('00000'.$asegurado[7], -5);

        $oAsegurado->AfiliacionFecha = Carbon::createFromFormat('d/m/Y', $asegurado[8])->format('d-m-Y');
        $oAsegurado->Paterno = $asegurado[9];
        $oAsegurado->Materno = $asegurado[10];
        $oAsegurado->Pnombre = $asegurado[11];
        $oAsegurado->Onombres = $asegurado[12];
        $oAsegurado->Genero = $asegurado[13];
        $oAsegurado->Fnacimiento = Carbon::createFromFormat('d/m/Y', $asegurado[14])->format('d-m-Y');
        $oAsegurado->IdDistritoDomicilio = $asegurado[15];
        $oAsegurado->Estado = $asegurado[16];
        $oAsegurado->Fbaja = $asegurado[17];
        $oAsegurado->DocumentoNumero = ($oAsegurado->DocumentoTipo == "1") ? (strlen($asegurado[18]) > 0 ? $asegurado[18] : $oAsegurado->AfiliacionNroFormato) : null;
        $oAsegurado->MotivoBaja = null;
        $oAsegurado->FbajaOK = null;
        $oAsegurado->save();
        return $oAsegurado;
    }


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
        $sisFiliacion->CodigoEstablAdscripcion = substr('00000'.$data['EESS'], -5);
        $sisFiliacion->AfiliacionFecha = Carbon::createFromFormat('Ymd', $data['FecAfiliacion'])->format('d-m-Y');    // 20211213

        // dd($sisFiliacion->toArray());
        
        // $sisFiliacion->AfiliacionFecha = Carbon::createFromFormat('Ymd', $data['FecAfiliacion'])->format('Y-m-d');    // 20211213
        $sisFiliacion->Paterno = $data['ApePaterno'];
        $sisFiliacion->Materno = $data['ApeMaterno'];
        $sisFiliacion->Pnombre = $data['Nombres'];
        $sisFiliacion->Onombres = null;
        $sisFiliacion->Genero = $data['Genero'];
        $sisFiliacion->Fnacimiento = Carbon::createFromFormat('Ymd', $data['FecNacimiento'])->format('d-m-Y');     // 19950815
        // $sisFiliacion->Fnacimiento = Carbon::createFromFormat('Ymd', $data['FecNacimiento'])->format('Y-m-d');     // 19950815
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
