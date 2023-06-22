<?php

namespace Modules\ConsultaExterna\Models\Demanda;

use app\Modules\ConsultaExterna\Models\ModelConsultaExterna;

class persona extends ModelConsultaExterna{

    protected $table ='SISJAEN.dbo.Persona';
    protected $primaryKey = 'IdPersona';

    protected $fillable = [
        'ApellidoPaterno',
        'ApellidoMaterno',
        'PrimerNombre',
        'SegundoNombre',
        'TercerNombre',
        'FechaNacimiento',
        'IdDocIdentidad',         
        'NroDocumento',
        'IdEstadoCivil',
        'IdTipoSexo',
        'NroHistoriaClinica',
        'IdTipoNumeracion',        
        'DireccionDomicilio',                        
        'IdGradoInstruccion',
        'IdEtnia',
        'UsoWebReniec',
        'IdIdioma',
        'Telefono',
        'Email',        
    ];

    protected $casts = [
     /*   'FechaNacimiento' => 'datetime',
        'madreTipoDocumento' => 'integer',*/
        
        'IdDocIdentidad' => 'integer',
        'IdEstadoCivil'=> 'integer',
        'IdTipoSexo'=> 'integer',       
        'IdTipoNumeracion' => 'integer', 
        'IdGradoInstruccion'=> 'integer',
        'IdEtnia'=> 'integer',      
        'IdIdioma'=> 'integer',

    ];




}


?>