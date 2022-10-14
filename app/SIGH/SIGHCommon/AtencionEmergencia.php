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
        'Motivo',
        'TE',
        'Relato',
        'Antecedentes',
        'EFGeneral',
        'EFRespiratorio',
        'EFCardiovascular',
        'EFAbdomen',
        'EFNeurologico',
        'EFGentouriano',
        'EFLocomotor',
        'Otros',
        'Evolucion',
    ];

}