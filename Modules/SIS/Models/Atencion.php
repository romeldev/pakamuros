<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaAtencion extends ModelEXT {

    protected $table = 'fua_atenciones';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'IdAtencion',

        // Colegio
        'ColegioCodigo',
        'ColegioNivel',
        'ColegioGrado',
        'ColegioSeccion',
        'ColegioTurno',

        // Personal que atiende
        'PersonalAtiende',
        'EsOfertaFlexible',
        'CodigoOfertaFlexible',
        'LugarAtencion',

        // Atencion
        'FormaIngreso',

        // origen de referencia
        'OrigenRefRenaes',
        'OrigenRefNumero',

        // Datos del asegurado/Usuario
        'IdDocIdentidad',
        'NumeroDocumento',
        'NumeroHistoria',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'PrimerNombre',
        'OtrosNombres',
        'IdSexo',
        'IdEtnia',
        'SaludMaterna',
        'FechaParto',
        'FechaNacimiento',
        'FechaFallecimiento',

        // Datos de la atencion
        'FechaAtencion',
        'IdUps',

        // Concepto Prestacional
        'IdCp',
        'CpAutorizacion',
        'CpMonto',

        // Hospitalizacion
        'FechaIngresoHos',
        'FechaAltaHos',
        'FechaCorteAdmin',

        //Otros datos de salida

        // Destino de referencia
        'origenRefRenaes',
        'origenRefNumero',
    ];
}
