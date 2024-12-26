<?php

namespace App\Models\Configuracion;

use App\Models\Mantenimiento\FactCatalogoServiciosPtos;
use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\PuntoCarga;

class FactCatalogoServicios extends ModelSIGH
{
    protected $table        = "FactCatalogoServicios";
    public $incrementing    = true;
    public $timestamps      = false;
    protected $primaryKey   = "IdProducto";
    protected $fillable     = [
        "IdProducto",
        "Codigo",
        "Nombre",
        "IdServicioGrupo",
        "IdServicioSubGrupo",
        "IdServicioSeccion",
        "IdServicioSubSeccion",
        "IdPartida",
        "IdCentroCosto",
        "CodMINSA",
        "CodMINSAnoActualiza",
        "EsCPT",
        "idOpcs",
        "NombreMINSA",
        "idEstado",
        "codigoSIS",
        "LabResultadoAutomatico",
        "idProveedor",
        "equipoCodigo",
    ];

    protected $casts = [
        'IdProducto' => 'integer',
        'IdServicioGrupo' => 'integer',
        'IdServicioSubGrupo' => 'integer',
        'IdServicioSeccion' => 'integer',
        'IdServicioSubSeccion' => 'integer',
        'IdPartida' => 'integer',
        'IdCentroCosto' => 'integer',
        'idOpcs' => 'integer',
        'idEstado' => 'integer',
        'idProveedor' => 'integer',
        'NoCubreSIS' => 'boolean',
    ];

    public function puntosCargaPivot()
    {
        return $this->hasMany(FactCatalogoServiciosPtos::class, 'idProducto');
    }

    public function FactCatalogoServiciosHosp()
    {
        return $this->hasMany(FactCatalogoServiciosHosp::class, 'IdProducto');
    }

    public function puntosCarga()
    {
        //create puntosCarga relationship
        return $this->hasManyThrough(
            PuntoCarga::class,
            FactCatalogoServiciosPtos::class,
            'idProducto',
            'IdPuntoCarga',
            'IdProducto',
            'IdPuntoCarga'
        );
    }

    public function getTextAttribute()
    {
        return "({$this->Codigo}) {$this->Nombre}";
    }
}
