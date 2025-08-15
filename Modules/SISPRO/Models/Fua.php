<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Maestra\Establecimiento;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;
use Carbon\Carbon;
use Modules\Procedimiento\Models\Orden;
use Modules\SIS\Models\FuaError;
use Modules\SISPRO\Models\Generador as FuaGenerator;
use Modules\SISPRO\Models\Maestra\CategoriaEess;
use Modules\SISPRO\Models\Maestra\EstadoFua;
use Modules\SISPRO\Models\Maestra\Etnia;
use Modules\SISPRO\Models\Maestra\Iiee;
use Modules\SISPRO\Models\Maestra\ModalidadAtencion;
use Modules\SISPRO\Models\Maestra\OrigenPersonal;
use Modules\SISPRO\Models\Maestra\Servicio;
use Modules\SISPRO\Models\Maestra\TipoAtencion;
use Modules\SISPRO\Models\Maestra\TipoDocumento;
use Modules\SISPRO\Traits\FuaBuilder;
use Modules\SISPRO\Traits\FuaSync;

class Fua extends ModelSISPRO {

    use FuaBuilder, FuaSync;

    // use Compoships, HasCompositePrimaryKey;
    use Compoships;

    protected $table = 'SIS_PRO.dbo.Fuas';

    protected $primaryKey =  'IdFua';

    public $timestamps = false;

    const ESTADO_ENVIO_PENDIENTE = 'PENDIENTE';
    const ESTADO_ENVIO_PROCESANDO = 'PROCESANDO';
    const ESTADO_ENVIO_OBSERVADO = 'OBSERVADO';
    const ESTADO_ENVIO_ACEPTADO = 'ACEPTADO';

    protected $fillable = [
        'IdAtencion',
        'IdPaquete',

        'IdEstado',
        'IdServicio',
        'Anio',
        'Mes',

        'FuaDisa',
        'Lote',
        'Correlativo',

        'IpressRenaes',

        // Colegio
        'CodigoIE',
        'IdNivelIE',
        'IdGradoIE',
        'SeccionIE',
        'IdTurnoIE',

        // Personal que atiende
        'PersonalAtiende',
        'CodigoOfertaFlexible',
        'IdLugarAtencion',
        'IdTipoAtencion',
        'OrigenRefRenaes',
        'OrigenRefNumero',

        // Datos del asegurado/Usuario
        'IdTipoDocumento',
        'NumeroDocumento',
        'NumeroHistoria',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'PrimerNombre',
        'OtrosNombres',
        'IdSexo',
        'IdEtnia',
        'IdEdad',
        'Edad',
        'IdCondicionMaterna',
        'FechaParto',
        'FechaNacimiento',
        'FechaFallecimiento',
        'AfiliacionDisa',
        'AfiliacionTipoFormato',
        'AfiliacionNroFormato',
        'IdSiasis',

        'AfiliacionCodigo', // (new)
        'AfiliacionNroIntegrante', // (new)
        'AfiliacionIdPlan', // (new)
        'AfiliacionGrupoPob', // (new)
        'IdDistritoDomicilio', // (new)

        // Datos de la atencion
        'FechaAtencion',
        'CodigoUps',
        'CodigoAutorizacion',
        'NroFuaVincular',

        // Concepto Prestacional
        'IdModalidadAtencion',
        'CpAutorizacion',
        'CpMonto',
        'CodigoPrestacion',

        // Hospitalizacion
        'FechaIngresoHos',
        'FechaAltaHos',
        'FechaCorteAdmin',

        // Salida
        'IdDestinoAsegurado',
        'DestinoRefRenaes',
        'DestinoRefNumero',

        'Observacion',
        'FechaRegistro',
        'IdDigitador',

        'EstadoObservaciones',

        'Manual',

        // fua vinculado
        'VincUdrAuto',
        'VincLoteAuto',
        'VincNroAuto',
        'VincDisaFua',
        'VincLoteFua',
        'VincNroFua',

        'IdResponsableFinal',

        'EstadoEnvio', // new
        'IdPaqueteActual', // new

        'IdAuditor',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdPaquete' => 'integer',
        'IdServicio' => 'integer',
        'IdEstado' => 'integer',
        'EstadoObservaciones' => 'array',

        //colegio
        'IdNivelIE' => 'integer',
        'IdGradoIE' => 'integer',
        'IdTurnoIE' => 'integer',

        // Personal que atiende
        'PersonalAtiende' => 'integer',
        'IdLugarAtencion' => 'integer',
        'IdTipoAtencion' => 'integer',

        // Datos del asegurado/Usuario
        'IdTipoDocumento' => 'integer',
        'IdSexo' => 'integer',
        'IdEtnia' => 'string',
        'IdEdad' => 'integer',
        'Edad' => 'integer',
        'IdCondicionMaterna' => 'integer',
        'FechaParto' => 'date',
        'FechaNacimiento' => 'date',
        'FechaFallecimiento' => 'date',

        // Datos de la atencion
        'FechaAtencion' => 'datetime',

        // Concepto Prestacional
        'IdModalidadAtencion' => 'integer',

        // Hospitalizacion
        'FechaIngresoHos' => 'date',
        'FechaAltaHos' => 'date',
        'FechaCorteAdmin' => 'date',

        // Otros datos de salida
        'IdDestinoAsegurado' => 'integer',

        'FechaRegistro' => 'datetime',
        'IdDigitador' => 'integer',
        'Manual' => 'boolean',
        'IdResponsableFinal' => 'integer',

        'AfiliacionGrupoPob' => 'string',

        'EstadoEnvio' => 'string',
        'IdPaqueteActual' => 'integer',

        'IdAuditor' => 'integer',
    ];

    public function getTituloAttribute()
    {
        return "FUA {$this->Numero}";
    }

    public function generarPdf($output='inline', $format='pdf')
    {
        $fua = $this;

        $fua->load('FuaSmis.Preventivo');

        $view = view('sispro::fua.index', compact('fua'))->render();

        if($format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '5mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '0');
        $pdf->loadHTML($view);

        if($output=='inline'){
            return $pdf->inline("FUA-{$this->NroFua}.pdf");
        }

        if($output=='output') {
            return $pdf->output();
        }
    }

    public function getPeriodoAttribute()
    {
        return $this->Anio . $this->Mes;
    }

    public function getCodigoAttribute()
    {
        return $this->Anio . $this->Mes;
    }

    public function fuaError()
    {
        return $this->belongsTo(FuaError::class, ['IdFua', 'IdPaqueteActual'], ['IdFua', 'IdPackage'])->withDefault();

        // return $this->hasOne(FuaError::class, 'IdFua', 'IdFua')
        //     ->whereColumn('fua_errors.IdPackage', 'fuas.IdPaqueteActual');
    }

    public function auditor()
    {
        return $this->belongsTo(Empleado::class, 'IdAuditor', 'IdEmpleado')->withDefault();
    }

    public function responsableFinal()
    {
        return $this->belongsTo(Empleado::class, 'IdResponsableFinal', 'IdEmpleado')->withDefault();
    }

    public function DestinoRefEstab()
    {
        return $this->belongsTo(Establecimiento::class, 'DestinoRefRenaes', 'Codigo')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function atenciones()
    {
        return $this->hasManyThrough(Atencion::class, FuaAtencion::class, 'IdFua', 'IdAtencion', 'IdFua', 'IdAtencion');
    }

    public function fuaAtenciones()
    {
        return $this->hasMany(FuaAtencion::class, 'IdFua', 'IdFua');
    }

    public function fuaObservaciones()
    {
        return $this->hasMany(FuaObservacion::class, 'IdFua', 'IdFua');
    }


    public function modalidadAtencion()
    {
        return $this->belongsTo(ModalidadAtencion::class, 'IdModalidadAtencion', 'IdModalidadAtencion')->withDefault();
    }

    public function digitador()
    {
        return $this->belongsTo(Empleado::class, 'IdDigitador', 'IdEmpleado')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'CodigoPrestacion', 'IdServicio')->withDefault();
    }

    public function paquete()
    {
        return $this->hasOne(Paquete::class, 'IdPaquete', 'IdPaquete')->withDefault();
    }

    public function paqueteActual()
    {
        return $this->belongsTo(Paquete::class, 'IdPaqueteActual', 'IdPaquete')->withDefault();
    }

    public function paquetes() {
        return $this->hasManyThrough(Paquete::class, PaqueteFua::class, 'IdFua', 'IdPaquete', 'IdFua', 'IdPaquete');
    }

    public function iiee()
    {
        return $this->belongsTo(Iiee::class, 'CodigoIE', 'Codigo')->withDefault();
    }

    public function fuaResponsable()
    {
        return $this->hasOne(FuaResponsable::class, 'IdFua', 'IdFua')->withDefault();
    }

    public function establecimientoOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'OrigenRefRenaes', 'Codigo')->withDefault();
    }

    public function ipress()
    {
        return $this->belongsTo(Establecimiento::class, 'IpressRenaes', 'Codigo')->withDefault();
    }

    public function etnia()
    {
        return $this->belongsTo(Etnia::class, 'IdEtnia', 'IdEtnia')->withDefault();
    }

    public function adicional()
    {
        return $this->hasOne(FuaAdicional::class, 'IdFua', 'IdFua')->withDefault();
    }
    public function fuaAdicional()
    {
        return $this->hasOne(FuaAdicional::class, 'IdFua', 'IdFua')->withDefault();
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'IdTipoDocumento', 'IdTipoDocumento');
    }

    public function fuaDiagnosticos()
    {
        return $this->hasMany(FuaDiagnostico::class, 'IdFua', 'IdFua');
    }

    public function fuaMedicamentos()
    {
        return $this->hasMany(FuaMedicamento::class, 'IdFua', 'IdFua');
    }

    public function fuaInsumos()
    {
        return $this->hasMany(FuaInsumo::class, 'IdFua', 'IdFua');
    }

    public function fuaProcedimientos()
    {
        return $this->hasMany(FuaProcedimiento::class, 'IdFua', 'IdFua');
    }

    public function fuaSmis()
    {
        return $this->hasMany(FuaSmi::class, 'IdFua', 'IdFua');
    }

    public function fuaServiciosAdicionales()
    {
        return $this->hasMany(FuaServicioAdicional::class, 'IdFua', 'IdFua');
    }

    public function sisFiliacion()
    {
        return $this->belongsTo(SisFiliacion::class, 'IdSiasis', 'idSiasis');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoFua::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function ordenProcedimiento()
    {
        return $this->hasOne(Orden::class, 'IdAtencion', 'IdAtencion');
    }

    public function getIsSentAttribute()
    {
        return $this->IdEstado == EstadoFua::ENVIADO;
    }

    public function getIsSignedAttribute()
    {
        return false;
    }

    public function getOrigenRefNumeroFormatAttribute()
    {
        $original = trim($this->OrigenRefNumero);
        // $original = '123-456';

        if($original==='') return null;

        $parts = explode('-', $original);

        $numero = count($parts)==1? trim($parts[0]): trim($parts[1]);

        $numero = (int) $numero;

        $formated = fill($numero, '0', 6);

        return $formated;
    }

    public function getNroFormatoAttribute()
    {
        return implode('-', [
            $this->IpressRenaes,
            $this->Lote,
            $this->Correlativo,
        ]);
        // return implode('-', [
        //     $this->FuaDisa,
        //     $this->Lote,
        //     $this->Correlativo,
        // ]);
    }

    public function getNroFuaAttribute()
    {
        if($this->Correlativo){
            return implode('-', [
                $this->FuaDisa,
                $this->Lote,
                $this->Correlativo,
            ]);
        }
        return null;
    }

    public function getNumeroAttribute()
    {
        if($this->Correlativo){
            return implode('-', [
                str_pad($this->IpressRenaes, 8, '0', STR_PAD_LEFT),
                $this->Lote,
                $this->Correlativo,
            ]);
        }
        return null;
    }
    public function getLoteCorrelativoAttribute()
    {
        if($this->Correlativo){
            return implode('-', [
                $this->Lote,
                $this->Correlativo,
            ]);
        }
        return null;
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->OtrosNombres,
        ]));
    }

    public function getVincUdrAutoFormatAttribute()
    {
        $value = trim($this->VincUdrAuto);
        return $value!==''? str_pad($value, 3, '0', STR_PAD_LEFT): null;
    }

    public function getVincLoteAutoFormatAttribute()
    {
        $value = trim($this->VincLoteAuto);
        return $value!==''? str_pad($value, 2, '0', STR_PAD_LEFT): null;
    }

    public function getVincNroAutoFormatAttribute()
    {
        $value = trim($this->VincNroAuto);
        return $value!==''? str_pad($value, 6, '0', STR_PAD_LEFT): null;
    }

    public function getCodigoAutorizacionFormatAttribute()
    {
        if($this->VincUdrAutoFormat!==null && $this->VincLoteAutoFormat!==null && $this->VincNroAutoFormat!==null) {
            return implode('-', [
                $this->VincUdrAutoFormat,
                $this->VincLoteAutoFormat,
                $this->VincNroAutoFormat,
            ]);
        }else {
            return null;
        }
    }

    public function getVincDisaFuaFormatAttribute()
    {
        $value = trim($this->VincDisaFua);
        return $value!==''? str_pad($value, 8, '0', STR_PAD_LEFT): null;
    }

    public function getVincLoteFuaFormatAttribute()
    {
        $value = trim($this->VincLoteFua);
        return $value!==''? str_pad($value, 2, '0', STR_PAD_LEFT): null;
    }

    public function getVincNroFuaFormatAttribute()
    {
        $value = trim($this->VincNroFua);
        return $value!==''? str_pad($value, 8, '0', STR_PAD_LEFT): null;
    }

    public function getNombresAttribute()
    {
        $value = $this->PrimerNombre;
        if($this->OtrosNombres) $value .= ' ' . $this->OtrosNombres;
        return $value;
    }

    public function getObservacionFormat()
    {
        $value = str_replace(["\r", "\n"], '', $this->Observacion);
        $value = substr($value, 0, 250);
    }

    public function getFuaVinculadoFormatAttribute()
    {
        if($this->VincDisaFuaFormat!==null && $this->VincLoteFuaFormat!==null && $this->VincNroFuaFormat!==null) {
            return implode('-', [
                $this->VincDisaFuaFormat,
                $this->VincLoteFuaFormat,
                $this->VincNroFuaFormat,
            ]);
        }else {
            return null;
        }
    }

    public function setCodigoAutorizacionAttribute($value)
    {
        $parts = explode('-', $value);

        if(count($parts)==3) {
            $udr = trim($parts[0]?? null);
            $lote = trim($parts[1]?? null);
            $nro = trim($parts[2]?? null);
        }else {
            $udr = '';
            $lote = '';
            $nro = '';
        }

        $this->VincUdrAuto = $udr!==''? intval($udr): null;
        $this->VincLoteAuto = $lote!==''? intval($lote): null;
        $this->VincNroAuto = $nro!==''? intval($nro): null;
    }

    public function getCodigoAutorizacionAttribute($value)
    {
        $udr = trim($this->VincUdrAuto);
        $lote = trim($this->VincLoteAuto);
        $nro = trim($this->VincNroAuto);

        if($udr==='' && $lote==='' && $nro==='') return null;

        return implode('-', [$udr, $lote, $nro]);
    }

    public function setFuaVinculadoAttribute($value)
    {
        $parts = explode('-', $value);
        if(count($parts)==3) {
            $disa = trim($parts[0]?? null);
            $lote = trim($parts[1]?? null);
            $nro = trim($parts[2]?? null);
        }else {
            $disa = '';
            $lote = '';
            $nro = '';
        }

        $this->VincDisaFua = $disa!==''? intval($disa): null;
        $this->VincLoteFua = $lote!==''? intval($lote): null;
        $this->VincNroFua = $nro!==''? intval($nro): null;
    }

    public function getFuaVinculadoAttribute($value)
    {
        $disa = trim($this->VincDisaFua);
        $lote = trim($this->VincLoteFua);
        $nro = trim($this->VincNroFua);

        if($disa==='' && $lote==='' && $nro==='') return null;

        return implode('-', [$disa, $lote, $nro]);
    }

    public function deleteData()
    {
        $fuaTmp = FuaTmp::add($this->FuaDisa, $this->Lote, $this->Correlativo);

        $s = $this->fuaSmis()->delete();
        $p = $this->fuaProcedimientos()->delete();
        $i = $this->fuaInsumos()->delete();
        $m = $this->fuaMedicamentos()->delete();
        $d = $this->fuaDiagnosticos()->delete();
        $r = $this->fuaResponsable()->delete();
        $a = $this->adicional()->delete();

        $fa = $this->fuaAtenciones()->delete();
        $f = $this->delete();
        // dd(compact('s', 'p', 'i', 'm', 'd', 'r', 'a', 'fa', 'f'));
        // $this->atenciones()->update(['IdFua' => null]);
        return true;
    }

    public function saveData($request)
    {
        $isNew = $this->IdFua==null;

        if($this->IdFua==null) {
            //verificar si hay un correlativo temporar para reusar
            $fuaGenerator = FuaTmp::next();
            if($fuaGenerator==null) $fuaGenerator = FuaGenerator::next();

            $this->IdDigitador = auth()->id();
            $this->FechaRegistro = now();
            $this->FuaDisa = $fuaGenerator->Disa;
            $this->Lote = $fuaGenerator->Lote;
            $this->Correlativo = $fuaGenerator->Numero;
        }
        $this->IdEstado = $request->IdEstado;

        $fechaAtencion = Carbon::create($request->FechaAtencion);
        $this->Anio = $fechaAtencion->year;
        $this->Mes = str_pad($fechaAtencion->month, 2, '0', STR_PAD_LEFT);
        $this->IpressRenaes = $request->IpressRenaes;

        // Colegio
        $this->CodigoIE = $request->CodigoIE;
        if($this->CodigoIE) {
            $this->IdNivelIE = $request->IdNivelIE;
            $this->IdGradoIE = $request->IdGradoIE;
            $this->SeccionIE = $request->SeccionIE;
            $this->IdTurnoIE = $request->IdTurnoIE;
        }else{
            $this->IdNivelIE = null;
            $this->IdGradoIE = null;
            $this->SeccionIE = null;
            $this->IdTurnoIE = null;
        }

        // Personal que atiende
        $this->PersonalAtiende = $request->PersonalAtiende;
        if( $this->PersonalAtiende == OrigenPersonal::ORFERTA_FLEXIBLE){
            $this->CodigoOfertaFlexible = $request->CodigoOfertaFlexible;
        }else {
            $this->CodigoOfertaFlexible = null;
        }

        $this->IdLugarAtencion = $request->IdLugarAtencion;
        $this->IdTipoAtencion = $request->IdTipoAtencion;

        if( $this->IdTipoAtencion == TipoAtencion::REFERENCIA){
            $this->OrigenRefRenaes = $request->OrigenRefRenaes;
            $this->OrigenRefNumero = $request->OrigenRefNumero;
        }else{
            $this->OrigenRefRenaes = null;
            $this->OrigenRefNumero = null;
        }

        // Datos del asegurado/Usuario
        $this->IdTipoDocumento = $request->IdTipoDocumento;
        $this->NumeroDocumento = $request->NumeroDocumento;
        $this->NumeroHistoria = $request->NumeroHistoria;
        $this->ApellidoPaterno = $request->ApellidoPaterno;
        $this->ApellidoMaterno = $request->ApellidoMaterno;
        $this->PrimerNombre = $request->PrimerNombre;
        $this->OtrosNombres = $request->OtrosNombres;
        $this->IdSexo = $request->IdSexo;
        $this->IdEtnia = $request->IdEtnia;
        $this->IdEdad = $request->IdEdad;
        $this->Edad = $request->Edad;

        $this->IdCondicionMaterna = $request->IdCondicionMaterna;
        if(in_array($this->IdCondicionMaterna, [1, 2])){
            $this->FechaParto = $request->FechaParto;
        }else{
            $this->FechaParto = null;
        }

        $this->FechaNacimiento = $request->FechaNacimiento;
        $this->FechaFallecimiento = $request->FechaFallecimiento;

        // Afiliacion
        $this->AfiliacionDisa = $request->AfiliacionDisa;
        $this->AfiliacionTipoFormato = $request->AfiliacionTipoFormato;
        $this->AfiliacionNroFormato = $request->AfiliacionNroFormato;
        $this->IdSiasis = $request->IdSiasis;
        $this->AfiliacionCodigo = $request->AfiliacionCodigo;
        $this->AfiliacionNroIntegrante = $request->AfiliacionNroIntegrante;
        $this->AfiliacionIdPlan = $request->AfiliacionIdPlan;
        $this->AfiliacionGrupoPob = $request->AfiliacionGrupoPob;

        $this->IdDistritoDomicilio = $request->IdDistritoDomicilio;

        // Datos de la atencion
        $this->IdAtencion = $request->IdAtencion;
        $this->FechaAtencion = $request->FechaAtencion;
        $this->CodigoUps = $request->CodigoUps;
        // $this->CodigoAutorizacion = $request->CodigoAutorizacion;
        $this->NroFuaVincular = $request->NroFuaVincular;

        // Concepto Prestacional
        $this->IdModalidadAtencion = $request->IdModalidadAtencion;
        $this->CodigoPrestacion = $request->CodigoPrestacion;
        if( in_array($this->IdModalidadAtencion, [2,3,6]) ){
            $this->CpAutorizacion = $request->CpAutorizacion;
            $this->CpMonto = $request->CpMonto;
        }else{
            $this->CpAutorizacion = null;
            $this->CpMonto = null;
        }

        // Hospitalizacion
        $this->FechaIngresoHos = $request->FechaIngresoHos;
        $this->FechaAltaHos = $request->FechaAltaHos;


        if( $this->IdDestinoAsegurado == 9 ){
            $this->FechaCorteAdmin = $request->FechaCorteAdmin;
        }else {
            $this->FechaCorteAdmin = null;
        }

        // Salida
        $this->IdDestinoAsegurado = $request->IdDestinoAsegurado;
        if( in_array($this->IdDestinoAsegurado, [3,4,5,6]) ){
            $this->DestinoRefRenaes = $request->DestinoRefRenaes;
            $this->DestinoRefNumero = $request->DestinoRefNumero;
        }else{
            $this->DestinoRefRenaes = null;
            $this->DestinoRefNumero = null;
        }

        $this->Observacion = $request->Observacion;
        $this->Manual = $request->Manual? true: false;


        // Guardar Fua Vinculado
        $this->FuaVinculado = $request->FuaVinculado;
        // if($request->FuaVinculado) {
        //     $parts = explode('-', $request->FuaVinculado);
        //     $this->VincDisaFua = (int) $parts[0];
        //     $this->VincLoteFua = (int) $parts[1];
        //     $this->VincNroFua = (int) $parts[2];
        // }

        // Guardar Codigo Autorizacion
        $this->CodigoAutorizacion = $request->CodigoAutorizacion;
        // if($request->CodigoAutorizacion) {
        //     $parts = explode('-', $request->CodigoAutorizacion);
        //     $this->VincUdrAuto = (int) $parts[0];
        //     $this->VincLoteAuto = (int) $parts[1];
        //     $this->VincNroAuto = (int) $parts[2];
        // }


        $this->IdResponsableFinal = $request->IdResponsableFinal;


        $this->save();

        $this->saveAtenciones([$request->IdAtencion]);

        $this->saveAdicional($request);

        if($request->Responsable['IdEmpleado']!=null){
            $this->saveFuaResponsable($request->Responsable);
        }

        $this->saveFuaDiagnosticos($request->Diagnosticos);
        $this->saveFuaMedicamentos($request->Medicamentos);
        $this->saveFuaInsumos($request->Insumos);
        $this->saveFuaProcedimientos($request->Procedimientos);
        $this->saveFuaSmis($request->Smis);
        $this->saveFuaServiciosAdicionales($request->ServiciosAdicionales);

        $this->load([
            'FuaDiagnosticos.Diagnostico',
            'FuaMedicamentos.Producto',
            'FuaInsumos.Producto',
            'FuaProcedimientos.Producto',
        ]);

        // dd('fua', $this->toArray());

        if($isNew == false && $request->IdEstado == EstadoFua::CERRADO && $this->IdAuditor==null) {
            $this->IdAuditor = auth()->id();
            $this->save();
        }

        return $this;
    }


    public function saveAtenciones($IdAtenciones)
    {
        $atencionesToDetele = $this->fuaAtenciones()->whereNotIn('IdAtencion', $IdAtenciones)->get();

        if($atencionesToDetele->count()) {
            dd('delete olds');
            $this->atenciones()->detach($atencionesToDetele->pluck('IdAtencion')->toArray());
        }

        foreach ($IdAtenciones as $IdAtencion) {
            FuaAtencion::updateOrCreate([
                'IdFua' => $this->IdFua,
                'IdAtencion' => $IdAtencion,
            ]);
        }
    }

    public function saveFuaSmis($data)
    {
        $detalles = collect($data)->map(function($row){
            return new FuaSmi($row);
        });
        $this->FuaSmis()->delete();
        $this->FuaSmis()->saveMany($detalles);
    }

    public function saveFuaResponsable($data)
    {
        $this->FuaResponsable->IdEmpleado = $data['IdEmpleado'];
        $this->FuaResponsable->IdTipoDocumento = $data['IdTipoDocumento'];
        $this->FuaResponsable->NumeroDocumento = $data['NumeroDocumento'];
        $this->FuaResponsable->IdTipoPersonal = $data['IdTipoPersonal'];
        $this->FuaResponsable->IdEspecialidad = $data['IdEspecialidad'];


        if($this->FuaResponsable->IdEspecialidad){
            $this->FuaResponsable->Rne = $data['Rne'];
            $this->FuaResponsable->EsEgresado = $data['Rne']? FuaResponsable::NO_EGRESADO: FuaResponsable::EGRESADO;
        }else{
            $this->FuaResponsable->Rne = null;
            $this->FuaResponsable->EsEgresado = FuaResponsable::NO_EGRESADO;
        }

        $this->FuaResponsable->Colegiatura = $data['Colegiatura'];
        $this->FuaResponsable->save();
        // dd('FuaResponsable', $this->FuaResponsable->toArray());
        return $this->FuaResponsable;
    }

    public function saveAdicional($request)
    {
        $this->Adicional->Peso = $request->Peso;
        $this->Adicional->Talla = $request->Talla;
        $this->Adicional->Presion = $request->Presion;
        // de la gestante
        $this->Adicional->GesCpn = $request->GesCpn;
        $this->Adicional->GesEdadGestacional = $request->GesEdadGestacional;
        $this->Adicional->GesAlturaUterina = $request->GesAlturaUterina;
        $this->Adicional->GesPartoVertical = $request->GesPartoVertical;
        $this->Adicional->GesNroCtrlPuerperio = $request->GesNroCtrlPuerperio;
        // Del recien nacido
        $this->Adicional->RnEdadGestacional = $request->RnEdadGestacional;
        $this->Adicional->RnApgar1 = $request->RnApgar1;
        $this->Adicional->RnApgar5 = $request->RnApgar5;
        $this->Adicional->RnCorteTardioCordon = $request->RnCorteTardioCordon;
        // Todos
        $this->Adicional->TodosNroCred = $request->TodosNroCred;
        $this->Adicional->TodosRnPrematuro = $request->TodosRnPrematuro;
        $this->Adicional->TodosBajoPesoNacer = $request->TodosBajoPesoNacer;
        $this->Adicional->TodosEnfCongenita = $request->TodosEnfCongenita;
        $this->Adicional->TodosNroFamiliaresGest = $request->TodosNroFamiliaresGest;
        $this->Adicional->TodosPab = $request->TodosPab;
        $this->Adicional->TodosTabEedpTepsi = $request->TodosTabEedpTepsi;
        $this->Adicional->TodosConsejeriaNutricional = $request->TodosConsejeriaNutricional;
        $this->Adicional->TodosConsejeriaIntegral = $request->TodosConsejeriaIntegral;
        $this->Adicional->TodosImc = $request->TodosImc;

        // Joven y adulto
        $this->Adicional->JoadEvaluacionIntegral = $request->JoadEvaluacionIntegral;
        // Adulto mayor
        $this->Adicional->AdmaVacam = $request->AdmaVacam;
        $this->Adicional->AdmaTamizajeSaludMental = $request->AdmaTamizajeSaludMental;

        // Vacunas
        $this->Adicional->VacunaBcg = $request->VacunaBcg;
        $this->Adicional->VacunaDtp = $request->VacunaDtp;
        $this->Adicional->VacunaApo = $request->VacunaApo;
        $this->Adicional->VacunaAsa = $request->VacunaAsa;
        $this->Adicional->VacunaSpr = $request->VacunaSpr;
        $this->Adicional->VacunaSr = $request->VacunaSr;
        $this->Adicional->VacunaHvb = $request->VacunaHvb;
        $this->Adicional->VacunaInfluenza = $request->VacunaInfluenza;
        $this->Adicional->VacunaParotid = $request->VacunaParotid;
        $this->Adicional->VacunaRubeola = $request->VacunaRubeola;
        $this->Adicional->VacunaRotavirus = $request->VacunaRotavirus;
        $this->Adicional->VacunaDtAdulto = $request->VacunaDtAdulto;
        $this->Adicional->VacunaIpv = $request->VacunaIpv;
        $this->Adicional->VacunaPentaval = $request->VacunaPentaval;
        $this->Adicional->VacunaAntiamarilica = $request->VacunaAntiamarilica;
        $this->Adicional->VacunaAntineumoc = $request->VacunaAntineumoc;
        $this->Adicional->VacunaAntitetanica = $request->VacunaAntitetanica;
        $this->Adicional->VacunaCompletasEdad = $request->VacunaCompletasEdad;
        $this->Adicional->VacunaVph = $request->VacunaVph;
        $this->Adicional->VacunaOtraVacuna = $request->VacunaOtraVacuna;
        $this->Adicional->VacunaGruposRiesgoHvb = $request->VacunaGruposRiesgoHvb;
        $this->Adicional->save();
        // dd('Adicional', $this->Adicional->toArray());
        return $this->Adicional;
    }

    public function saveFuaDiagnosticos($data)
    {
        $detalles = collect($data)->map(function($row, $key){
            $row['NumeroDx'] = $key +1;
            return new FuaDiagnostico($row);
        });

        $this->fuaDiagnosticos()->delete();
        $this->fuaDiagnosticos()->saveMany($detalles);
        // dd('diagnosticos', $this->fuaDiagnosticos->toArray());
        return $detalles;
    }

    public function saveFuaMedicamentos($data)
    {
        $detalles = collect($data)->map(function($row){
            $row['NumeroDx'] = $this->fuaDiagnosticos->where('CodigoDx', $row['CodigoDx'])->first()->NumeroDx;
            return new FuaMedicamento($row);
        });
        $this->fuaMedicamentos()->delete();
        $this->fuaMedicamentos()->saveMany($detalles);
        // dd('medicamentos', $detalles->toArray());
        return $detalles;
    }

    public function saveFuaInsumos($data)
    {
        $detalles = collect($data)->map(function($row){
            $row['NumeroDx'] = $this->fuaDiagnosticos->where('CodigoDx', $row['CodigoDx'])->first()->NumeroDx;
            return new FuaInsumo($row);
        });
        $this->fuaInsumos()->delete();
        $this->fuaInsumos()->saveMany($detalles);
        // dd('insumos', $detalles->toArray());
        return $detalles;
    }

    public function saveFuaProcedimientos($data)
    {
        $detalles = collect($data)->map(function($row){
            $row['NumeroDx'] = $this->fuaDiagnosticos->where('CodigoDx', $row['CodigoDx'])->first()->NumeroDx;
            return new FuaProcedimiento($row);
        });
        $this->fuaProcedimientos()->delete();
        $this->fuaProcedimientos()->saveMany($detalles);
        // dd('procedimientos', $detalles->toArray());
        return $detalles;
    }
    public function saveFuaServiciosAdicionales($data)
    {
        $detalles = collect($data)->map(function($row){
            return new FuaServicioAdicional(['Codigo'=>$row]);
        });
        $this->FuaServiciosAdicionales()->delete();
        $this->FuaServiciosAdicionales()->saveMany($detalles);
    }

    public function getTrama($periodoProd, $mesProd)
    {
        $codigoUdr = parametro(305);

        $categoriaEess = CategoriaEess::find(parametro(303));

        $puntoDigitacion = parametro(304);

        $trama = new GeneradorTrama('Atencion');

        $appVersion = env('APP_VERSION', '1.0.0');

        $digitador = Empleado::find(auth()->id());

        // dd($afiliacion->toArray());


        // 1. Identificador unico de la atencion
        $trama->setValue(1, $this->IdFua);

        // 2. DISA del FUA de la Atencion
        $trama->setValue(2, $this->FuaDisa);

        // 3. Lote del FUA de la atencion
        $trama->setValue(3, $this->Lote);

        // 4. Numero del formato del FUA de la atencion
        $trama->setValue(4, $this->Correlativo);

        // 5. Unidad Desconcentrada Regional (parametro: 305)
        $trama->setValue(5, $codigoUdr);

        $codigoIpress = str_pad($this->IpressRenaes, 8, '0', STR_PAD_LEFT);
        // 6. IPRESS que realiza la atencion
        $trama->setValue(6, $codigoIpress);

        // 7. Categoria de la IPRESS que realiza la atencion
        $trama->setValue(7, $categoriaEess->IdCategoriaEess);

        // 8. Nivel de IPRESS que realiza la atencion
        $trama->setValue(8, $categoriaEess->Nivel);

        // 9. Punto de digitación
        $trama->setValue(9, $puntoDigitacion);

        // 10. Indica si el FUA es por reconsideración
        $trama->setValue(10, 'N');

        // 11. DISA del FUA de reconsideración
        $trama->setValue(11, null);

        // 12. Lote del FUA de reconsideración
        $trama->setValue(12, null);

        // 13. Número de formato del FUA a reconsiderar
        $trama->setValue(13, null);

        // 14. Identificador del Convenio (0 en caso de no existir)
        $trama->setValue(14, 0); //TODO

        // 15. Componente del asegurado
        $trama->setValue(15, 1); //TODO

        // 16. DISA del formato del asegurado SIS
        $trama->setValue(16, $this->AfiliacionDisa);

        // 17. Lote del formato del asegurado SIS
        $trama->setValue(17, $this->AfiliacionTipoFormato);

        // 18. Número del formato del asegurado SIS
        $trama->setValue(18, $this->AfiliacionNroFormato);

        // 19. Correlativo del integrante del asegurado y secuencia para las inscripciones
        $trama->setValue(19, $this->AfiliacionNroIntegrante);

        // 20. Tipo de tabla del contrato del asegurado SIS
        $trama->setValue(20, $this->AfiliacionCodigo);

        // 21. Identificador del contrato del asegurado SIS
        $trama->setValue(21, $this->IdSiasis);

        // 22. Plan de cobertura del asegurado
        $trama->setValue(22, $this->AfiliacionIdPlan);

        // 23. Grupo poblacional de asegurado
        $trama->setValue(23, null); // TODO: Si viene en la consulta pero no se guarda en db

        // 24. Tipo de documento de identidad del asegurado
        $trama->setValue(24, $this->IdTipoDocumento);

        // 25. Número de documento de identidad del asegurado
        $trama->setValue(25, $this->NumeroDocumento);

        // 26. Apellido paterno del asegurado
        $trama->setValue(26, $this->ApellidoPaterno);

        // 27. Apellido materno del asegurado
        $trama->setValue(27, $this->ApellidoMaterno);

        // 28. Primer nombre del asegurado
        $trama->setValue(28, $this->PrimerNombre);

        // 29. Otros nombres del asegurado
        $trama->setValue(29, $this->OtrosNombres);

        // 30. Fecha de nacimiento
        $trama->setValue(30, $this->FechaNacimiento->format('d/m/Y'));

        // 31. Sexo del asegurado
        $trama->setValue(31, $this->IdSexo);

        // 32. Código del distrito del asegurado
        $trama->setValue(32, $this->IdDistritoDomicilio);

        // 33. Historia clínica del asegurado
        $trama->setValue(33, $this->NumeroHistoria);

        // 34. Tipo de atención
        $trama->setValue(34, $this->IdTipoAtencion);

        // 35. Condición materna del asegurado
        $trama->setValue(35, $this->IdCondicionMaterna);

        // 36. Modalidad de atención
        $trama->setValue(36, $this->IdModalidadAtencion);

        // 37. Número de autorización (Obligatorio si ate#36 es “2”, “3” o “6”)
        $trama->setValue(37, $this->CpAutorizacion);

        // 38. Monto autorizado por el concepto prestacional (Obligatorio si ate#36 es “2”, “3” o “6”)
        $trama->setValue(38, $this->CpMonto);

        // 39. Fecha y hora de la atención
        $trama->setValue(39, $this->FechaAtencion->format('d/m/Y H:i'));

        // 40. RENAES de la IPRESS de referencia
        $trama->setValue(40, $this->OrigenRefRenaes? str_pad($this->OrigenRefRenaes, '10', '0', STR_PAD_LEFT): null);

        // 41. Número de hoja de referencia
        // dd('OrigenRefNumeroFormat', $this->OrigenRefNumeroFormat);
        // $trama->setValue(41, $this->OrigenRefNumeroFormat);
        $trama->setValue(41, $this->OrigenRefNumero);

        // 42. Prestación principal de la atención
        $trama->setValue(42, $this->CodigoPrestacion);

        // 43. Personal que atiende
        $trama->setValue(43, $this->PersonalAtiende);

        // 44. Lugar de atención
        $trama->setValue(44, $this->IdLugarAtencion);

        // 45. Destino del asegurado
        $trama->setValue(45, $this->IdDestinoAsegurado);

        // 46. Fecha de ingreso a hospitalización
        $trama->setValue(46, null);

        // 47. Fecha de alta de la hospitalización
        $trama->setValue(47, null);

        // 48. RENAES de la IPRESS a la que se refiere/contrarefiere
        $trama->setValue(48,$this->DestinoRefRenaes? str_pad($this->DestinoRefRenaes, '10', '0', STR_PAD_LEFT): null  );

        // 49. Número de hoja de referencia/contrareferencia

        $trama->setValue(49, $this->DestinoRefNumero);

        // 50. Fecha de parto o fecha probable de parto
        $trama->setValue(50, $this->FechaParto? $this->FechaParto->format('d/m/Y') : null);

        // 51. Grupo de riesgo vacuna HVB (Hepatitis Viral B)
        $trama->setValue(51, '00');

        // 52. Institución educativa
        $trama->setValue(52, $this->CodigoIE);

        // 53. Nivel educativo en el que cursa el asegurado de la institución educativa
        $trama->setValue(53, $this->IdNivelIE);

        // 54. Grado educativo en el que cursa el asegurado de la institución educativa
        $trama->setValue(54, $this->IdGradoIE);

        // 55. Sección educativa en el que cursa el asegurado de la institución educativa
        $trama->setValue(55, $this->SeccionIE);

        // 56. Turno educativo en el que cursa el asegurado de la institución educativa
        $trama->setValue(56, $this->IdTurnoIE);

        // 57. Indica si el asegurado está cursando como educación especial en la institución educativa
        $trama->setValue(57, null);

        // 58. Anexo de la institución educativa
        $trama->setValue(58, null);

        // 59. Fecha de fallecimiento del asegurado
        $trama->setValue(59, $this->FechaFallecimiento? $this->FechaFallecimiento->format('d/m/Y') : null);

        // 60. RENAES de la IPRESS de oferta flexible que atiende
        $trama->setValue(60, $this->CodigoOfertaFlexible);

        // 61. Etnia
        $trama->setValue(61, $this->IdEtnia);

        // 62. Institución Administradora de Fondos de Aseguramiento en Salud (IAFAS)
        $trama->setValue(62, null);

        // 63. Seguro de la IAFAS
        $trama->setValue(63, null);

        // 64. Unidad de Prestación de Servicio (UPS)
        $trama->setValue(64, $this->CodigoUps);

        // 65. Fecha de corte administrativo
        $trama->setValue(65, $this->FechaCorteAdmin? $this->FechaCorteAdmin->format('d/m/Y') : null);

        // 66. UDR de código autorización de reporte vinculado
        $trama->setValue(66, $this->VincUdrAutoFormat);

        // 67. Lote de código autorización de reporte vinculado
        $trama->setValue(67, $this->VincLoteAutoFormat);

        // 68. Secuencia de código autorización de reporte vinculado
        $trama->setValue(68, $this->VincNroAutoFormat);

        // 69. DISA o RENAES del FUA vinculado (de acuerdo a la numeración)
        $trama->setValue(69, $this->VincDisaFuaFormat);

        // 70. Lote del FUA vinculado
        $trama->setValue(70, $this->VincLoteFuaFormat);

        // 71. Número de FUA vinculado
        $trama->setValue(71, $this->VincNroFuaFormat);

        // 72. Tipo de documento del responsable de la atención
        $trama->setValue(72, $this->fuaResponsable->IdTipoDocumento);

        // 73. Número de documento del responsable de la atención
        $trama->setValue(73, $this->fuaResponsable->NumeroDocumento);

        // 74. Tipo de personal de salud del responsable de la atención
        $trama->setValue(74, $this->fuaResponsable->IdTipoPersonal);

        // 75. Especialidad del responsable de la atención
        $trama->setValue(75, $this->fuaResponsable->IdEspecialidad);

        // 76. Indica si el responsable de la atención es egresado
        $trama->setValue(76, $this->fuaResponsable->EsEgresado);

        // 77. Colegiatura del responsable de la atención
        $trama->setValue(77, $this->fuaResponsable->Colegiatura);

        // 78. RNE del responsable de la atención
        $trama->setValue(78, $this->fuaResponsable->Rne);

        // 79. Período de producción
        $trama->setValue(79, $periodoProd);

        // 80. Mes de producción
        $trama->setValue(80, $mesProd);

        // 81. Tipo de documento del digitador que registra la atención
        $trama->setValue(81, $digitador->TipoDocumento->CodigoSIS);

        // 82. Número de documento del digitador que registra la atención
        $trama->setValue(82, trim($digitador->DNI));

        // 83. Fecha y hora de registro de la atención
        $trama->setValue(83, $this->FechaAtencion->format('d/m/Y H:i'));

        // 84. Observación consignada para la atención
        //remove saltos de linea
        $observacion = str_replace(["\r", "\n"], '', $this->Observacion);
        $trama->setValue(84, $observacion);

        // 85. Versión del aplicativo con el que se registró la atención
        $trama->setValue(85, $appVersion);

        // 86. Código de autorización emitido por el módulo SITEDS, asociado a este FUA
        $trama->setValue(86, null);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }

    public function getTramaOld($periodoProd, $mesProd)
    {
        $codigoUdr = parametro(305);

        $categoriaEess = CategoriaEess::find(parametro(303));

        $puntoDigitacion = parametro(304);

        $trama = new GeneradorTrama('Atencion');

        $appVersion = env('APP_VERSION', '1.0.0');

        $digitador = Empleado::find(auth()->id());

        // dd($afiliacion->toArray());


        // 1. Identificador unico de la atencion
        $trama->setValue(1, $this->IdFua);

        // 2. DISA del FUA de la Atencion
        $trama->setValue(2, $this->FuaDisa);

        // 3. Lote del FUA de la atencion
        $trama->setValue(3, $this->Lote);

        // 4. Numero del formato del FUA de la atencion
        $trama->setValue(4, $this->Correlativo);

        // 5. Unidad Desconcentrada Regional (parametro: 305)
        $trama->setValue(5, $codigoUdr);

        $codigoIpress = str_pad($this->IpressRenaes, 8, '0', STR_PAD_LEFT);
        // 6. IPRESS que realiza la atencion
        $trama->setValue(6, $codigoIpress);

        // 7. Categoria de la IPRESS que realiza la atencion
        $trama->setValue(7, $categoriaEess->IdCategoriaEess);

        // 8. Nivel de IPRESS que realiza la atencion
        $trama->setValue(8, $categoriaEess->Nivel);

        // 9. Punto de digitación
        $trama->setValue(9, $puntoDigitacion);

        // 10. Indica si el FUA es por reconsideración
        $trama->setValue(10, 'N');

        // 11. DISA del FUA de reconsideración
        $trama->setValue(11, null);

        // 12. Lote del FUA de reconsideración
        $trama->setValue(12, null);

        // 13. Número de formato del FUA a reconsiderar
        $trama->setValue(13, null);

        // 14. Identificador del Convenio (0 en caso de no existir)
        $trama->setValue(14, 0); //TODO

        // 15. Componente del asegurado
        $trama->setValue(15, 1); //TODO

        // dd($this->sisFiliacion->toArray());
        // 16. DISA del formato del asegurado SIS
        $trama->setValue(16, $this->sisFiliacion->AfiliacionDisa);

        // 17. Lote del formato del asegurado SIS
        $trama->setValue(17, $this->sisFiliacion->AfiliacionTipoFormato);

        // 18. Número del formato del asegurado SIS
        $trama->setValue(18, $this->sisFiliacion->AfiliacionNroFormato);

        // 19. Correlativo del integrante del asegurado y secuencia para las inscripciones
        $trama->setValue(19, $this->sisFiliacion->AfiliacionNroIntegrante);

        // 20. Tipo de tabla del contrato del asegurado SIS
        $trama->setValue(20, $this->sisFiliacion->Codigo);

        // 21. Identificador del contrato del asegurado SIS
        $trama->setValue(21, $this->sisFiliacion->idSiasis);

        // 22. Plan de cobertura del asegurado
        $trama->setValue(22, $this->sisFiliacion->IdPlan);

        // 23. Grupo poblacional de asegurado
        $trama->setValue(23, null); // TODO: Si viene en la consulta pero no se guarda en db

        // 24. Tipo de documento de identidad del asegurado
        $trama->setValue(24, $this->sisFiliacion->DocumentoTipo);

        // 25. Número de documento de identidad del asegurado
        $trama->setValue(25, $this->sisFiliacion->DocumentoNumero);

        // 26. Apellido paterno del asegurado
        $trama->setValue(26, $this->sisFiliacion->Paterno);

        // 27. Apellido materno del asegurado
        $trama->setValue(27, $this->sisFiliacion->Materno);

        // 28. Primer nombre del asegurado
        $trama->setValue(28, $this->sisFiliacion->Pnombre);

        // 29. Otros nombres del asegurado
        $trama->setValue(29, $this->sisFiliacion->Onombres);

        // 30. Fecha de nacimiento
        $trama->setValue(30, $this->sisFiliacion->Fnacimiento->format('d/m/Y'));

        // 31. Sexo del asegurado
        $trama->setValue(31, $this->sisFiliacion->Genero);

        // 32. Código del distrito del asegurado
        $trama->setValue(32, $this->sisFiliacion->IdDistritoDomicilio);

        // 33. Historia clínica del asegurado
        $trama->setValue(33, $this->NumeroHistoria);

        // 34. Tipo de atención
        $trama->setValue(34, $this->IdTipoAtencion);

        // 35. Condición materna del asegurado
        $trama->setValue(35, $this->IdCondicionMaterna);

        // 36. Modalidad de atención
        $trama->setValue(36, $this->IdModalidadAtencion);

        // 37. Número de autorización (Obligatorio si ate#36 es “2”, “3” o “6”)
        $trama->setValue(37, $this->CpAutorizacion);

        // 38. Monto autorizado por el concepto prestacional (Obligatorio si ate#36 es “2”, “3” o “6”)
        $trama->setValue(38, $this->CpMonto);

        // 39. Fecha y hora de la atención
        $trama->setValue(39, $this->FechaAtencion->format('d/m/Y H:i'));

        // 40. RENAES de la IPRESS de referencia
        $trama->setValue(40, $this->OrigenRefRenaes? str_pad($this->OrigenRefRenaes, '10', '0', STR_PAD_LEFT): null);

        // 41. Número de hoja de referencia


        $trama->setValue(41, $this->OrigenRefNumero);

        // 42. Prestación principal de la atención
        $trama->setValue(42, $this->CodigoPrestacion);

        // 43. Personal que atiende
        $trama->setValue(43, $this->PersonalAtiende);

        // 44. Lugar de atención
        $trama->setValue(44, $this->IdLugarAtencion);

        // 45. Destino del asegurado
        $trama->setValue(45, $this->IdDestinoAsegurado);

        // 46. Fecha de ingreso a hospitalización
        $trama->setValue(46, null);

        // 47. Fecha de alta de la hospitalización
        $trama->setValue(47, null);

        // 48. RENAES de la IPRESS a la que se refiere/contrarefiere
        $trama->setValue(48, $this->DestinoRefRenaes);

        // 49. Número de hoja de referencia/contrareferencia
        $trama->setValue(49, $this->DestinoRefNumero);

        // 50. Fecha de parto o fecha probable de parto
        $trama->setValue(50, $this->FechaParto? $this->FechaParto->format('d/m/Y') : null);

        // 51. Grupo de riesgo vacuna HVB (Hepatitis Viral B)
        $trama->setValue(51, '00');

        // 52. Institución educativa
        $trama->setValue(52, $this->CodigoIE);

        // 53. Nivel educativo en el que cursa el asegurado de la institución educativa
        $trama->setValue(53, $this->IdNivelIE);

        // 54. Grado educativo en el que cursa el asegurado de la institución educativa
        $trama->setValue(54, $this->IdGradoIE);

        // 55. Sección educativa en el que cursa el asegurado de la institución educativa
        $trama->setValue(55, $this->SeccionIE);

        // 56. Turno educativo en el que cursa el asegurado de la institución educativa
        $trama->setValue(56, $this->IdTurnoIE);

        // 57. Indica si el asegurado está cursando como educación especial en la institución educativa
        $trama->setValue(57, null);

        // 58. Anexo de la institución educativa
        $trama->setValue(58, null);

        // 59. Fecha de fallecimiento del asegurado
        $trama->setValue(59, $this->FechaFallecimiento? $this->FechaFallecimiento->format('d/m/Y') : null);

        // 60. RENAES de la IPRESS de oferta flexible que atiende
        $trama->setValue(60, $this->CodigoOfertaFlexible);

        // 61. Etnia
        $trama->setValue(61, $this->IdEtnia);

        // 62. Institución Administradora de Fondos de Aseguramiento en Salud (IAFAS)
        $trama->setValue(62, null);

        // 63. Seguro de la IAFAS
        $trama->setValue(63, null);

        // 64. Unidad de Prestación de Servicio (UPS)
        $trama->setValue(64, $this->CodigoUps);

        // 65. Fecha de corte administrativo
        $trama->setValue(65, $this->FechaCorteAdmin? $this->FechaCorteAdmin->format('d/m/Y') : null);

        // 66. UDR de código autorización de reporte vinculado
        $trama->setValue(66, null);

        // 67. Lote de código autorización de reporte vinculado
        $trama->setValue(67, null);

        // 68. Secuencia de código autorización de reporte vinculado
        $trama->setValue(68, null);

        // 69. DISA o RENAES del FUA vinculado (de acuerdo a la numeración)
        $trama->setValue(69, null);

        // 70. Lote del FUA vinculado
        $trama->setValue(70, null);

        // 71. Número de FUA vinculado
        $trama->setValue(71, null);

        // 72. Tipo de documento del responsable de la atención
        $trama->setValue(72, $this->fuaResponsable->IdTipoDocumento);

        // 73. Número de documento del responsable de la atención
        $trama->setValue(73, $this->fuaResponsable->NumeroDocumento);

        // 74. Tipo de personal de salud del responsable de la atención
        $trama->setValue(74, $this->fuaResponsable->IdTipoPersonal);

        // 75. Especialidad del responsable de la atención
        $trama->setValue(75, $this->fuaResponsable->IdEspecialidad);

        // 76. Indica si el responsable de la atención es egresado
        $trama->setValue(76, $this->fuaResponsable->EsEgresado);

        // 77. Colegiatura del responsable de la atención
        $trama->setValue(77, $this->fuaResponsable->Colegiatura);

        // 78. RNE del responsable de la atención
        $trama->setValue(78, $this->fuaResponsable->Rne);

        // 79. Período de producción
        $trama->setValue(79, $periodoProd);

        // 80. Mes de producción
        $trama->setValue(80, $mesProd);

        // 81. Tipo de documento del digitador que registra la atención
        $trama->setValue(81, $digitador->TipoDocumento->CodigoSIS);

        // 82. Número de documento del digitador que registra la atención
        $trama->setValue(82, trim($digitador->DNI));

        // 83. Fecha y hora de registro de la atención
        $trama->setValue(83, $this->FechaAtencion->format('d/m/Y H:i'));

        // 84. Observación consignada para la atención
        //remove saltos de linea
        $observacion = str_replace(["\r", "\n"], '', $this->Observacion);
        $trama->setValue(84, $observacion);

        // 85. Versión del aplicativo con el que se registró la atención
        $trama->setValue(85, $appVersion);

        // 86. Código de autorización emitido por el módulo SITEDS, asociado a este FUA
        $trama->setValue(86, null);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }


    public function getTramaAttribute()
    {
        $codigoUdr = parametro(305);

        $categoriaEess = CategoriaEess::find(parametro(303));

        $puntoDigitacion = parametro(304);

        $trama = new GeneradorTrama('Atencion');

        $appVersion = env('APP_VERSION', '1.0.0');

        $digitador = Empleado::find(auth()->id());

        // dd($afiliacion->toArray());


        // 1. Identificador unico de la atencion
        $trama->setValue(1, $this->IdFua);

        // 2. DISA del FUA de la Atencion
        $trama->setValue(2, $this->FuaDisa);

        // 3. Lote del FUA de la atencion
        $trama->setValue(3, $this->Lote);

        // 4. Numero del formato del FUA de la atencion
        $trama->setValue(4, $this->Correlativo);

        // 5. Unidad Desconcentrada Regional (parametro: 305)
        $trama->setValue(5, $codigoUdr);

        $codigoIpress = str_pad($this->IpressRenaes, 8, '0', STR_PAD_LEFT);
        // 6. IPRESS que realiza la atencion
        $trama->setValue(6, $codigoIpress);

        // 7. Categoria de la IPRESS que realiza la atencion
        $trama->setValue(7, $categoriaEess->IdCategoriaEess);

        // 8. Nivel de IPRESS que realiza la atencion
        $trama->setValue(8, $categoriaEess->Nivel);

        // 9. Punto de digitación
        $trama->setValue(9, $puntoDigitacion);

        // 10. Indica si el FUA es por reconsideración
        $trama->setValue(10, 'N');

        // 11. DISA del FUA de reconsideración
        $trama->setValue(11, null);

        // 12. Lote del FUA de reconsideración
        $trama->setValue(12, null);

        // 13. Número de formato del FUA a reconsiderar
        $trama->setValue(13, null);

        // 14. Identificador del Convenio (0 en caso de no existir)
        $trama->setValue(14, 0); //TODO

        // 15. Componente del asegurado
        $trama->setValue(15, 1); //TODO

        // 16. DISA del formato del asegurado SIS
        $trama->setValue(16, $this->sisFiliacion->AfiliacionDisa);

        // 17. Lote del formato del asegurado SIS
        $trama->setValue(17, $this->sisFiliacion->AfiliacionTipoFormato);

        // 18. Número del formato del asegurado SIS
        $trama->setValue(18, $this->sisFiliacion->AfiliacionNroFormato);

        // 19. Correlativo del integrante del asegurado y secuencia para las inscripciones
        $trama->setValue(19, $this->sisFiliacion->AfiliacionNroIntegrante);

        // 20. Tipo de tabla del contrato del asegurado SIS
        $trama->setValue(20, $this->sisFiliacion->Codigo);

        // 21. Identificador del contrato del asegurado SIS
        $trama->setValue(21, $this->sisFiliacion->idSiasis);

        // 22. Plan de cobertura del asegurado
        $trama->setValue(22, $this->sisFiliacion->IdPlan);

        // 23. Grupo poblacional de asegurado
        $trama->setValue(23, null); // TODO: Si viene en la consulta pero no se guarda en db

        // 24. Tipo de documento de identidad del asegurado
        $trama->setValue(24, $this->sisFiliacion->DocumentoTipo);

        // 25. Número de documento de identidad del asegurado
        $trama->setValue(25, $this->sisFiliacion->DocumentoNumero);

        // 26. Apellido paterno del asegurado
        $trama->setValue(26, $this->sisFiliacion->Paterno);

        // 27. Apellido materno del asegurado
        $trama->setValue(27, $this->sisFiliacion->Materno);

        // 28. Primer nombre del asegurado
        $trama->setValue(28, $this->sisFiliacion->Pnombre);

        // 29. Otros nombres del asegurado
        $trama->setValue(29, $this->sisFiliacion->Onombres);

        // 30. Fecha de nacimiento
        $trama->setValue(30, $this->sisFiliacion->Fnacimiento->format('d/m/Y'));

        // 31. Sexo del asegurado
        $trama->setValue(31, $this->sisFiliacion->Genero);

        // 32. Código del distrito del asegurado
        $trama->setValue(32, $this->sisFiliacion->IdDistritoDomicilio);

        // 33. Historia clínica del asegurado
        $trama->setValue(33, $this->NumeroHistoria);

        // 34. Tipo de atención
        $trama->setValue(34, $this->IdTipoAtencion);

        // 35. Condición materna del asegurado
        $trama->setValue(35, $this->IdCondicionMaterna);

        // 36. Modalidad de atención
        $trama->setValue(36, $this->IdModalidadAtencion);

        // 37. Número de autorización (Obligatorio si ate#36 es “2”, “3” o “6”)
        $trama->setValue(37, $this->CpAutorizacion);

        // 38. Monto autorizado por el concepto prestacional (Obligatorio si ate#36 es “2”, “3” o “6”)
        $trama->setValue(38, $this->CpMonto);

        // 39. Fecha y hora de la atención
        $trama->setValue(39, $this->FechaAtencion->format('d/m/Y H:i'));

        // 40. RENAES de la IPRESS de referencia
        $trama->setValue(40, $this->OrigenRefRenaes? str_pad($this->OrigenRefRenaes, '10', '0', STR_PAD_LEFT): null);

        // 41. Número de hoja de referencia
        $trama->setValue(41, $this->OrigenRefNumero);

        // 42. Prestación principal de la atención
        $trama->setValue(42, $this->CodigoPrestacion);

        // 43. Personal que atiende
        $trama->setValue(43, $this->PersonalAtiende);

        // 44. Lugar de atención
        $trama->setValue(44, $this->IdLugarAtencion);

        // 45. Destino del asegurado
        $trama->setValue(45, $this->IdDestinoAsegurado);

        // 46. Fecha de ingreso a hospitalización
        $trama->setValue(46, null);

        // 47. Fecha de alta de la hospitalización
        $trama->setValue(47, null);

        // 48. RENAES de la IPRESS a la que se refiere/contrarefiere
        $trama->setValue(48, $this->DestinoRefRenaes? str_pad($this->DestinoRefRenaes, '10', '0', STR_PAD_LEFT): null );

        // 49. Número de hoja de referencia/contrareferencia
        $trama->setValue(49, $this->DestinoRefNumero);

        // 50. Fecha de parto o fecha probable de parto
        $trama->setValue(50, $this->FechaParto? $this->FechaParto->format('d/m/Y') : null);

        // 51. Grupo de riesgo vacuna HVB (Hepatitis Viral B)
        $trama->setValue(51, '00');

        // 52. Institución educativa
        $trama->setValue(52, $this->CodigoIE);

        // 53. Nivel educativo en el que cursa el asegurado de la institución educativa
        $trama->setValue(53, $this->IdNivelIE);

        // 54. Grado educativo en el que cursa el asegurado de la institución educativa
        $trama->setValue(54, $this->IdGradoIE);

        // 55. Sección educativa en el que cursa el asegurado de la institución educativa
        $trama->setValue(55, $this->SeccionIE);

        // 56. Turno educativo en el que cursa el asegurado de la institución educativa
        $trama->setValue(56, $this->IdTurnoIE);

        // 57. Indica si el asegurado está cursando como educación especial en la institución educativa
        $trama->setValue(57, null);

        // 58. Anexo de la institución educativa
        $trama->setValue(58, null);

        // 59. Fecha de fallecimiento del asegurado
        $trama->setValue(59, $this->FechaFallecimiento? $this->FechaFallecimiento->format('d/m/Y') : null);

        // 60. RENAES de la IPRESS de oferta flexible que atiende
        $trama->setValue(60, $this->CodigoOfertaFlexible);

        // 61. Etnia
        $trama->setValue(61, $this->IdEtnia);

        // 62. Institución Administradora de Fondos de Aseguramiento en Salud (IAFAS)
        $trama->setValue(62, null);

        // 63. Seguro de la IAFAS
        $trama->setValue(63, null);

        // 64. Unidad de Prestación de Servicio (UPS)
        $trama->setValue(64, $this->CodigoUps);

        // 65. Fecha de corte administrativo
        $trama->setValue(65, $this->FechaCorteAdmin? $this->FechaCorteAdmin->format('d/m/Y') : null);

        // 66. UDR de código autorización de reporte vinculado
        $trama->setValue(66, null);

        // 67. Lote de código autorización de reporte vinculado
        $trama->setValue(67, null);

        // 68. Secuencia de código autorización de reporte vinculado
        $trama->setValue(68, null);

        // 69. DISA o RENAES del FUA vinculado (de acuerdo a la numeración)
        $trama->setValue(69, null);

        // 70. Lote del FUA vinculado
        $trama->setValue(70, null);

        // 71. Número de FUA vinculado
        $trama->setValue(71, null);

        // 72. Tipo de documento del responsable de la atención
        $trama->setValue(72, $this->fuaResponsable->IdTipoDocumento);

        // 73. Número de documento del responsable de la atención
        $trama->setValue(73, $this->fuaResponsable->NumeroDocumento);

        // 74. Tipo de personal de salud del responsable de la atención
        $trama->setValue(74, $this->fuaResponsable->IdTipoPersonal);

        // 75. Especialidad del responsable de la atención
        $trama->setValue(75, $this->fuaResponsable->IdEspecialidad);

        // 76. Indica si el responsable de la atención es egresado
        $trama->setValue(76, $this->fuaResponsable->EsEgresado);

        // 77. Colegiatura del responsable de la atención
        $trama->setValue(77, $this->fuaResponsable->Colegiatura);

        // 78. RNE del responsable de la atención
        $trama->setValue(78, $this->fuaResponsable->Rne);

        // 79. Período de producción
        $trama->setValue(79, $this->FechaAtencion->format('Y'));

        // 80. Mes de producción
        $trama->setValue(80, $this->FechaAtencion->format('m'));

        // 81. Tipo de documento del digitador que registra la atención
        $trama->setValue(81, $digitador->TipoDocumento->CodigoSIS);

        // 82. Número de documento del digitador que registra la atención
        $trama->setValue(82, trim($digitador->DNI));

        // 83. Fecha y hora de registro de la atención
        $trama->setValue(83, $this->FechaAtencion->format('d/m/Y H:i'));

        // 84. Observación consignada para la atención
        //remove saltos de linea
        $observacion = str_replace(["\r", "\n"], '', $this->Observacion);
        $trama->setValue(84, $observacion);

        // 85. Versión del aplicativo con el que se registró la atención
        $trama->setValue(85, $appVersion);

        // 86. Código de autorización emitido por el módulo SITEDS, asociado a este FUA
        $trama->setValue(86, null);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }
}
