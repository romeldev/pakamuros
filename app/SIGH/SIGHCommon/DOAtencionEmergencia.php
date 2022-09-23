<?php

namespace App\SIGH\SIGHCommon;

class DOAtencionEmergencia extends ModelSIGH {

    protected $table = 'AtencionesEmergencia';
    protected $primaryKey = 'IdAtencionEmergencia';

    protected $fillable = [
        'IdTipoAgenteAGAN',
        'IdGrupoOcupacionalALAB',
        'IdPosicionLesionadoALAB',
        'IdUbicacionLesionado',
        'IdTipoTransporte',
        'IdTipoVehiculo',
        'IdClaseAccidente',
        'IdRelacionAgresorVictima',
        'IdSeguridad',
        'IdTipoEvento',
        'IdLugarEvento',
        'IdCausaExternaMorbilidad',
        'IdAtencion',
        'IdAtencionEmergencia',
    ];

    public static function Insertar()
    {
        dd('DOAtencionEmergencia.php Insertar');
    }
}