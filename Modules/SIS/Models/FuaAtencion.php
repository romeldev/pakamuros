<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\ModelEXT;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Etnia;
use Carbon\Carbon;

class FuaAtencion extends ModelEXT {
    protected $table = 'SISFuaAtencion';

    protected $primaryKey =  null;

    public $incrementing = false;

    // PK
    // idCuentaAtencion,
    // FuaDisa,
    // FuaLote,
    // FuaNumero,

    protected $fillable = [
        'idCuentaAtencion',
        'FuaDisa',
        'FuaLote',
        'FuaNumero',
        'EstablecimientoCodigoRenaes',
        'Reconsideracion',
        'ReconsideracionCodigoDisa',
        'ReconsideracionLote',
        'ReconsideracionNroFormato',
        'FuaComponente',
        'Situacion',
        'AfiliacionDisa',
        'AfiliacionTipoFormato',
        'AfiliacionNroFormato',
        'CodigoTipoFormato',
        'OrigenAseguradoInstitucion',
        'OrigenAseguradoCodigo',
        'Edad',
        'GrupoEtareo',
        'Genero',
        'FuaAtencion',
        'FuaCondicionMaterna',
        'FuaNrohistoria',

        'FuaConceptoPr', //OK
        'FuaConceptoPrAutoriz', //OK
        'FuaConceptoPrMonto', //OK

        'FuaAtencionFecha', //OK
        'FuaAtencionHora', //OK

        'FuaReferidoOrigenCodigoRenaes',
        'FuaReferidoOrigenNreferencia',
        'FuaCodigoPrestacion',
        'FuaPersonalQatiende',
        'FuaAtencionLugar',
        'FuaDestino',
        'FuaHospitalizadoFingreso',
        'FuaHospitalizadoFalta',
        'FuaReferidoDestinoCodigoRenaes',
        'FuaReferidoDestinoNreferencia',
        'FuaMedicoDNI',
        'FuaMedico',
        'FuaMedicoTipo',
        'AfiliacionNroIntegrante',
        'Codigo',
        'idSiasis',
        'FuaObservaciones',
        'CabDniUsuarioRegistra',
        'UltimaFechaAddMod',
        'CabEstado',
        'FuaFechaParto',
        'EstablecimientoDistrito',
        'Anio',
        'Mes',
        'CostoTotal',
        'Apaterno',
        'Amaterno',
        'Pnombre',
        'Onombre',
        'fnacimiento',
        'Autogenerado',
        'DocumentoTipo',
        'DocumentoNumero',
        'EstablecimientoCategoria',
        'CostoServicio',
        'CostoMedicamento',
        'CostoProcedimiento',
        'CostoInsumo',
        'MedicoDocumentoTipo',
        'ate_grupoRiesgo',
        'CabCodigoPuntoDigitacion',
        'CabCodigoUDR',
        'CabNroEnvioAlSIS',
        'CabOrigenDelRegistro',
        'CabVersionAplicativo',
        'CabIdentificacionPaquete',
        'IdentificacionArfsis',
        'CabFechaFuaPrimeraVez',
        'PeriodoOrigen',
        'FuacolegioCodigo',
        'FuacolegioNivel',
        'FuacolegioGrado',
        'FuacolegioSeccion',
        'FuacolegioTurno',
        'Fuaetnia',
        'FuafechaFallecimiento',
        'FuaUPS',
        'FuaCodAutorizacion', //OK
        'FuaFechaCorteAdm', //OK
        'FuaVersionFormato',
        'FuaTipoAnexo2015',
        'FuaCodOferFlexible',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
        'Edad' => 'integer',
        'FuaAtencion' => 'integer',
        'FuaConceptoPr' => 'integer',
        'FuaPersonalQatiende' => 'integer',
        'CabCodigoPuntoDigitacion' => 'integer',
        'CabIdentificacionPaquete' => 'integer',
        'IdentificacionArfsis' => 'integer',
        'FuaTipoAnexo2015' => 'integer',
        'FuafechaFallecimiento' => 'datetime',
    ];

    function medicoAtiende()
    {
        return $this->belongsTo(Medico::class, 'FuaPersonalQatiende', 'IdMedico')->withDefault();
    }

    function docIdentidad()
    {
        return $this->belongsTo(DocIdentidad::class, 'DocumentoTipo', 'IdDocIdentidad')->withDefault();
    }

    public function etnia()
    {
        return $this->belongsTo(Etnia::class, 'Fuaetnia', 'codetni')->withDefault();
    }

    function getFechaNacimientoAttribute()
    {
        return Carbon::createFromFormat('d/m/Y', $this->attributes['fnacimiento']);
    }

    function getFechaAtencionAttribute()
    {
        return Carbon::createFromFormat('d/m/Y', $this->attributes['FuaAtencionFecha']);
    }

    function getFechaPartoAttribute()
    {
        if ($this->attributes['FuaFechaParto']) {
            return Carbon::createFromFormat('d/m/Y', $this->attributes['FuaFechaParto']);
        }

        return null;
    }

    function generar($request){
        dd('generar', $request->toArray());
    }

}
