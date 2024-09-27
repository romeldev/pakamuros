<?php

namespace Modules\Common\Models;

use App\Models\ModelSISJAEN;

class AuditoriaReniec extends ModelSISJAEN

{
    protected $table = 'AuditoriaReniec';
    protected $primaryKey = 'IdAuditoria';
   
    protected $fillable = [
        'IdAuditoria',
        'IdApp',
        'Usuario',
        'IpUsuario',
        'UrlAplicativo',
        'ModuloAplicativo',
        'TipoDocumentoConsulta',
        'NumeroDocumentoConsulta',
        'FechaHoraConsulta',
        'RespuestaConsulta',
        'Observaciones',
        'Payload'
    ];

    protected $casts = [
        'FechaHoraConsulta' => 'datetime',
        'Payload' => 'array',
    ];
    
    public static function Agregar($IdApp, $Usuario, $IpUsuario, $UrlAplicativo, $ModuloAplicativo, $TipoDocumentoConsulta,$NumeroDocumentoConsulta,$RespuestaConsulta,$Observaciones=null,$Payload=null): ?AuditoriaReniec
    {
        return AuditoriaReniec::create([            
            'IdApp'=>$IdApp,
            'Usuario'=>$Usuario,
            'IpUsuario'=>$IpUsuario,
            'UrlAplicativo'=>$UrlAplicativo,
            'ModuloAplicativo'=>$ModuloAplicativo,
            'TipoDocumentoConsulta'=>$TipoDocumentoConsulta,
            'NumeroDocumentoConsulta'=>$NumeroDocumentoConsulta,           
            'FechaHoraConsulta' => now(),
            'RespuestaConsulta'=>$RespuestaConsulta,
            'Observaciones'=>$Observaciones,
            'Payload'=>$Payload
        ]);
    }


}
