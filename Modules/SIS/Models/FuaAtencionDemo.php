<?php

namespace Modules\SIS\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\Etnia;
use Modules\SIS\Traits\FuaGenerateExcel;

class FuaAtencionDemo extends ModelBase {

    use FuaGenerateExcel;

    protected $table = 'fua_atenciones';

    protected $primaryKey =  'IdFuaAtencion';

    public $timestamps = false;

    protected $fillable = [
        'FuaDisa',
        'FuaLote',
        'FuaNumero',

        'IdAtencion',
        'IpressRenaes',

        // Colegio
        'CodigoIE',
        'IdNivelIE',
        'IdGradoIE',
        'SeccionIE',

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
    ];
}
