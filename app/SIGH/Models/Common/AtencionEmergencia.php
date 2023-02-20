<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Emergencia\CausaExternaMorbilidad;
use App\SIGH\Models\Emergencia\ClaseAccidente;
use App\SIGH\Models\Emergencia\GrupoOcupacionalALAB;
use App\SIGH\Models\Emergencia\LugarEvento;
use App\SIGH\Models\Emergencia\PosicionLesionadoALAB;
use App\SIGH\Models\Emergencia\RelacionAgresorVictima;
use App\SIGH\Models\Emergencia\Seguridad;
use App\SIGH\Models\Emergencia\TipoAgenteAGAN;
use App\SIGH\Models\Emergencia\TipoEvento;
use App\SIGH\Models\Emergencia\TipoTransporte;
use App\SIGH\Models\Emergencia\TipoVehiculo;
use App\SIGH\Models\Emergencia\UbicacionLesionado;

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

        // new fields
        'IdMedico',
        'IdEvolucion',
        'FechaRegistro',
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

        'IdMedico' => 'integer',
        'IdEvolucion' => 'integer',
        'FechaRegistro' => 'datetime',
    ];

    public function causaExternaMorbilidad()
    {
        return $this->belongsTo(CausaExternaMorbilidad::class, 'IdCausaExternaMorbilidad', 'IdCausaExternaMorbilidad')->withDefault();
    }

    public function lugarEvento()
    {
        return $this->belongsTo(LugarEvento::class, 'IdLugarEvento', 'IdLugarEvento')->withDefault();
    }

    public function tipoEvento()
    {
        return $this->belongsTo(TipoEvento::class, 'IdTipoEvento', 'IdTipoEvento')->withDefault();
    }

    public function seguridad()
    {
        return $this->belongsTo(Seguridad::class, 'IdSeguridad', 'IdSeguridad')->withDefault();
    }

    public function relacionAgresorVictima()
    {
        return $this->belongsTo(RelacionAgresorVictima::class, 'IdRelacionAgresorVictima', 'IdRelacionAgresorVictima')->withDefault();
    }

    public function claseAccidente()
    {
        return $this->belongsTo(ClaseAccidente::class, 'IdClaseAccidente', 'IdClaseAccidente')->withDefault();
    }

    public function tipoVehiculo()
    {
        return $this->belongsTo(TipoVehiculo::class, 'IdTipoVehiculo', 'IdTipoVehiculo')->withDefault();
    }

    public function tipoTransporte()
    {
        return $this->belongsTo(TipoTransporte::class, 'IdTipoTransporte', 'IdTipoTransporte')->withDefault();
    }

    public function ubicacionLesionado()
    {
        return $this->belongsTo(UbicacionLesionado::class, 'IdUbicacionLesionado', 'IdUbicacionLesionado')->withDefault();
    }

    public function posicionLesionadoALAB()
    {
        return $this->belongsTo(PosicionLesionadoALAB::class, 'IdPosicionLesionadoALAB', 'IdPosicionLesionadoALAB')->withDefault();
    }

    public function grupoOcupacionalALAB()
    {
        return $this->belongsTo(GrupoOcupacionalALAB::class, 'IdGrupoOcupacionalALAB', 'IdGrupoOcupacionalALAB')->withDefault();
    }

    public function tipoAgenteAGAN()
    {
        return $this->belongsTo(TipoAgenteAGAN::class, 'IdTipoAgenteAGAN', 'IdTipoAgenteAGAN')->withDefault();
    }
}
