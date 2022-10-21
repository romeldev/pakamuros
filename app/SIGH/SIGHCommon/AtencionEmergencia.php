<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class AtencionEmergencia extends ModelSIGH {

    protected $table = 'AtencionesEmergencia';
    
    protected $primaryKey = 'IdAtencionEmergencia';

    protected $fillable = [
        'IdAtencion',
        'IdCausaExternaMorbilidad',
        'IdLugarEvento',
        'IdTipoEvento',
        'IdSeguridad',
        'IdRelacionAgresorVictima',
        'IdClaseAccidente',
        'IdTipoVehiculo',
        'IdTipoTransporte',
        'IdUbicacionLesionado',
        'IdPosicionLesionadoALAB',
        'IdGrupoOcupacionalALAB',
        'IdTipoAgenteAGAN',
        // ANAMNESIS
        'Motivo',           // old
        'TE',               //old
        'Relato',
        'Antecedentes',
        'EFGeneral',
        'EFRespiratorio',
        'EFCardiovascular',
        'EFAbdomen',
        'EFNeurologico',
        'EFGentouriano',    //old
        'EFLocomotor',
        'Otros',            //old
        'Evolucion',

        'TiempoEnfermedad', //new
        'MotivoConsulta',   //new
        'EFGenitorurinario',//new
        'EFOtros',          //new
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdCausaExternaMorbilidad' => 'integer',
        'IdLugarEvento' => 'integer',
        'IdTipoEvento' => 'integer',
        'IdSeguridad' => 'integer',
        'IdRelacionAgresorVictima' => 'integer',
        'IdClaseAccidente' => 'integer',
        'IdTipoVehiculo' => 'integer',
        'IdTipoTransporte' => 'integer',
        'IdUbicacionLesionado' => 'integer',
        'IdPosicionLesionadoALAB' => 'integer',
        'IdGrupoOcupacionalALAB' => 'integer',
        'IdTipoAgenteAGAN' => 'integer',
    ];
}