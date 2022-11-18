<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;

class CatalogoServicio extends ModelSIGH {

    protected $table = 'FactCatalogoServicios';

    protected $primaryKey = 'IdProducto';

    protected $fillable = [
        'Codigo',
        'Nombre',
        'IdServicioGrupo',
        'IdServicioSubGrupo',
        'IdServicioSeccion',
        'IdServicioSubSeccion',
        'IdPartida',
        'IdCentroCosto',
        'CodMINSA',
        'CodMINSAnoActualiza',
        'EsCPT',
        'idOpcs',
        'NombreMINSA',
        'idEstado',
        'codigoSIS',
        'LabResultadoAutomatico',
        'idProveedor',
        'equipoCodigo',
    ];

    protected $casts = [
        'IdServicioGrupo',
        'IdServicioSubGrupo',
        'IdServicioSeccion',
        'IdServicioSubSeccion',
        'IdPartida',
        'IdCentroCosto',
        'idOpcs',
        'idEstado',
        'idProveedor',
    ];

    public function financiamientos()
    {
        return $this->hasMany(CatalogoServiciosHosp::class, 'IdProducto', 'IdProducto');
    }

    public function precios()
    {
        return $this->hasMany(CatalogoServiciosHosp::class, 'IdProducto', 'IdProducto');
    }
}
