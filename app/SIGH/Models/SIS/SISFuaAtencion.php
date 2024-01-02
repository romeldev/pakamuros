<?php

namespace App\SIGH\Models\SIS;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\ModelEXT;

class SISFuaAtencion extends ModelEXT {

    protected $table = 'SISFuaAtencion';

    protected $primaryKey = 'idCuentaAtencion';

    public $incrementing = false;

    protected $fillable = [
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
        'FuaConceptoPr',
        'FuaConceptoPrAutoriz',
        'FuaConceptoPrMonto',
        'FuaAtencionFecha',
        'FuaAtencionHora',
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
        'FuaCodAutorizacion',
        'FuaFechaCorteAdm',
        'FuaVersionFormato',
        'FuaTipoAnexo2015',
        'FuaCodOferFlexible',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function fuaAtencionDIA()
    {
        return $this->hasMany(SisFuaAtencionDIA::class, 'idCuentaAtencion', 'idCuentaAtencion');
    }

    public function fuaAtencionINS()
    {
        return $this->hasMany(SisFuaAtencionINS::class, 'idCuentaAtencion', 'idCuentaAtencion');
    }

    public function fuaAtencionMED()
    {
        return $this->hasMany(SisFuaAtencionMED::class, 'idCuentaAtencion', 'idCuentaAtencion');
    }

    public function FuaAtencionPRO()
    {
        return $this->hasMany(SisFuaAtencionPRO::class, 'idCuentaAtencion', 'idCuentaAtencion');
    }

    public function fuaAtencionSMI()
    {
        return $this->hasMany(SisFuaAtencionSMI::class, 'idCuentaAtencion', 'idCuentaAtencion');
    }

    public function actualizaDespachosEnFarmacia($idCuenta, $params302, $tipoSrv, $idFuenteFinan, $dxPrincipal = null){
        $ins = SisFuaAtencionINS::where('idCuentaAtencion', $idCuenta)->get();
        $med = SisFuaAtencionMED::where('idCuentaAtencion', $idCuenta)->get();
        dd('HGJ-PENDIENTE DE TERMINAR');
    }
}
