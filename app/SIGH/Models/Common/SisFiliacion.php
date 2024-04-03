<?php

namespace App\SIGH\Models\Common;

use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;

class SisFiliacion extends ModelEXT {

    protected $table = 'SisFiliaciones';

    protected $primaryKey = 'idSiasis';

    const DOCUMENTO_TIPO_DNI = 1;
    const DOCUMENTO_TIPO_CE = 3;

    const GENERO_MASCULINO = 1;
    const GENERO_FEMENINO = 0;

    public $incrementing = false;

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
        'IdPlan',
        'Payload',

        // (new)
        'FechaCaducidad',
    ];

    protected $casts = [
        'AfiliacionFecha' => 'date',
        'Fnacimiento' => 'date',
        'Genero' => 'integer',
        'DocumentoTipo' => 'integer',
        'Payload' => 'array',
        'FechaCaducidad' => 'date',
    ];

    protected $appends = [
        'Edad',
        'IdTipoEdad',
        'EdadDescripcion',
    ];

    public function getDateFormat()
    {
        return env('DEV_EXT_DATE_FORMAT', 'd-m-Y');
    }


    public function getApellidosNombresAttribute()
    {
        return str_replace("  ", " ", trim(implode(' ',[
            $this->Paterno,
            $this->Materno,
            $this->Pnombre,
            $this->Onombres,
        ])));
    }

    public function getDocumentoTipoTextAttribute()
    {
        if($this->DocumentoTipo == self::DOCUMENTO_TIPO_DNI) {
            return 'DNI';
        }else if($this->DocumentoTipo == self::DOCUMENTO_TIPO_CE) {
            return 'CE';
        }
        return null;
    }

    public function getGeneroTextAttribute()
    {
        if($this->Genero == self::GENERO_MASCULINO) {
            return 'Masculino';
        }else if($this->Genero == self::GENERO_FEMENINO) {
            return 'Femenino';
        }
        return null;
    }

    public function distritoDomicilio()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoDomicilio', 'IdDistrito')->withDefault();
    }

    public function establecimiento()
    {
        return $this->belongsTo(Establecimiento::class, 'CodigoEstablAdscripcion', 'Codigo')->withDefault();
    }

    public function establecimientoAdscrito()
    {
        return $this->belongsTo(Establecimiento::class, 'CodigoEstab', 'Codigo');
    }

    public function getCodigoEstabAttribute()
    {
        return (strlen($this->CodigoEstablAdscripcion) >= 5)
            ? substr($this->CodigoEstablAdscripcion, -5)
            : str_pad($this->CodigoEstablAdscripcion, 5, '0', STR_PAD_LEFT);
    }

    public function getEdadDescripcionAttribute()
    {
        $IdTipoEdad = $this->IdTipoEdad;
        $Edad = $this->Edad;

        if($IdTipoEdad == Edad::YEARS) {
            return "$Edad años";
        }else if($IdTipoEdad == Edad::MONTHS) {
            return "$Edad meses";
        }else if($IdTipoEdad == Edad::DAYS) {
            return "$Edad dias";
        }else if($IdTipoEdad == Edad::HOURS) {
            return "$Edad horas";
        }
        return null;
    }

    public function getIdTipoEdadAttribute()
    {
        if(!$this->Fnacimiento) return null;
        $years = $this->Fnacimiento->diff(now())->format('%y');
        if($years > 0){
            return Edad::YEARS;
        }else{
            $months = $this->Fnacimiento->diff(now())->format('%m');
            if($months > 0) {
                return Edad::MONTHS;
            }else {
                $days = $this->Fnacimiento->diff(now())->format('%d');
                if($days > 0) {
                    return Edad::DAYS;
                }else {
                    return Edad::HOURS;
                }
            }
        }
    }

    public function getEdadAttribute()
    {
        if(!$this->Fnacimiento) return null;

        $IdTipoEdad = $this->IdTipoEdad;

        if($IdTipoEdad == Edad::YEARS) {
            return $this->Fnacimiento->diff(now())->format('%y');
        }else if($IdTipoEdad == Edad::MONTHS) {
            return $this->Fnacimiento->diff(now())->format('%m');
        }else if($IdTipoEdad == Edad::DAYS) {
            return $this->Fnacimiento->diff(now())->format('%d');
        }else if($IdTipoEdad == Edad::HOURS) {
            return $this->Fnacimiento->diff(now())->format('%h');
        }

        return null;
    }

    public function getCodigoAseguradoAttribute()
    {
        if($this->AfiliacionNroFormato){
            return implode('-', [
                $this->AfiliacionDisa,
                $this->AfiliacionTipoFormato,
                $this->AfiliacionNroFormato
            ]);
        }
        return null;
    }

    public function getNroAfiliacionAttribute()
    {
        if($this->AfiliacionNroFormato){
            return implode('-', [
                $this->AfiliacionTipoFormato,
                $this->AfiliacionNroFormato
            ]);
        }
        return null;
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
        $nombres = explode(' ', $data['Nombres']);
        $Pnombre = $nombres[0];
        unset($nombres['0']);
        $Onombres = implode(" ", $nombres);

        $AfiliacionFecha = Carbon::createFromFormat('Ymd', $data['FecAfiliacion'])->format('d-m-Y');
        $fBaja = $data['FecCaducidad']? Carbon::createFromFormat('Ymd', $data['FecCaducidad'])->format('d-m-Y'): null;

        $sisFiliacion = SisFiliacion::find($data['IdNumReg'])?? new SisFiliacion();
        $sisFiliacion->idSiasis = $data['IdNumReg'];
        $sisFiliacion->Codigo = $data['Tabla'];
        $sisFiliacion->AfiliacionDisa = $data['Disa'];
        $sisFiliacion->AfiliacionTipoFormato = $data['TipoFormato'];
        $sisFiliacion->AfiliacionNroFormato = $data['NroContrato'];
        $sisFiliacion->AfiliacionNroIntegrante = null;
        $sisFiliacion->DocumentoTipo = $data['TipoDocumento'];
        $sisFiliacion->CodigoEstablAdscripcion = substr('00000'.$data['EESS'], -5);
        $sisFiliacion->AfiliacionFecha = $AfiliacionFecha;
        $sisFiliacion->Paterno = (String)$data['ApePaterno'];
        $sisFiliacion->Materno = (String)$data['ApeMaterno'];
        $sisFiliacion->Pnombre = $Pnombre;
        $sisFiliacion->Onombres = $Onombres?? null;
        // $sisFiliacion->Genero = $data['Genero']==1? 1: ($data['Genero']==2? 2: null); // GALENHOS DESKTOP LO GUARDA TAL CUAL
        $sisFiliacion->Genero = $data['Genero'];
        $sisFiliacion->Fnacimiento = Carbon::createFromFormat('Ymd', $data['FecNacimiento'])->format('d-m-Y');     // 19950815
        $sisFiliacion->IdDistritoDomicilio = $data['IdUbigeo'];
        $sisFiliacion->Estado = $data['Estado']=='ACTIVO';
        $sisFiliacion->Fbaja = $fBaja;
        $sisFiliacion->DocumentoNumero = $data['NroDocumento'];
        $sisFiliacion->MotivoBaja = null; // always
        $sisFiliacion->FbajaOK = null; // always
        $sisFiliacion->canal = null; // always
        $sisFiliacion->Payload = $data;


        $sisFiliacion->FechaCaducidad = ((string) $data['FecCaducidad'])?
            Carbon::createFromFormat('Ymd', $data['FecCaducidad'])->format('d-m-Y'): null;


        $sisFiliacion->save();
        // $sisFiliacion->refresh();
        return $sisFiliacion;
    }

    public static function firstWord($value)
    {
        return explode(' ', $value)[0]?? null;
    }


}
