<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class InstitucionEducativa extends ModelSIS {

    protected $table = 'm_iiee';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'IEQW_ID_NUMREGISTROIE',
        'IEQW_V_CODIGODRE',
        'IEQW_V_NOMBREDRE',
        'IEQW_V_CODIGOUGEL',
        'IEQW_V_NOMBREUGEL',
        'IEQW_V_CODIGOMODULAR',
        'IEQW_V_ANEXO',
        'IEQW_V_NOMBREIE',
        'IEQW_V_CODIGOLOCAL',
        'IEQW_V_UGIGEOIE_INEI',
        'IEQW_V_UBIGEOIE_NOMBRE',
        'IEQW_V_CODIGOCENTRO_POBLADO',
        'IEQW_V_NOMBRECENTRO_POBLADO',
        'IEQW_V_DIRECCIONIE',
        'IEQW_V_NIVELMODALIDAD',
        'IEQW_V_TIPOGESTION',
        'IEQW_V_FORMASERVICIO',
        'IEQW_V_TURNO',
        'IEQW_D_FECHAREGISTRO_IE',
        'IEQW_V_ESTADO',
        'IEQW_D_FECHARETIRO',
        'IEQW_V_NOMBREDIRECTOR_IE',
        'IEQW_V_TELEFONO_IE',
        'IEQW_V_LONGITUD',
        'IEQW_V_LATITUD',
        'IEQW_V_AMBITOQALIWARMA',
        'IEQW_V_USUARIOCREA',
        'IEQW_D_FECCREA',
        'IEQW_V_DOCUMENTOCREA',
        'IEQW_V_USUARIOACT',
        'IEQW_D_FECACT',
        'IEQW_V_DOCUMENTOACT',
        'IEQW_B_FLAGREGISTROELIMINADO',
        'IEQW_V_CODIGOCOLEGIO',
    ];

    public function getCodigoNombreAttribute()
    {
        return $this->IEQW_V_CODIGOCOLEGIO . ' - ' . $this->IEQW_V_NOMBREIE;
    }
}
