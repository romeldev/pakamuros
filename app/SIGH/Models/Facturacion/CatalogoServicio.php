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
        'IdServicioGrupo' => 'integer',
        'IdServicioSubGrupo' => 'integer',
        'IdServicioSeccion' => 'integer',
        'IdServicioSubSeccion' => 'integer',
        'IdPartida' => 'integer',
        'IdCentroCosto' => 'integer',
        'idOpcs' => 'integer',
        'idEstado' => 'integer',
        'idProveedor' => 'integer',
    ];

    public $appends = [
        'Nombre',
        'NombreMINSA',
    ];

    public function financiamientos()
    {
        return $this->hasMany(CatalogoServicioHosp::class, 'IdProducto', 'IdProducto');
    }

    public function precios()
    {
        return $this->hasMany(CatalogoServicioHosp::class, 'IdProducto', 'IdProducto');
    }

    public function puntos()
    {
        return $this->hasMany(CatalogoServicioPto::class, 'idProducto', 'IdProducto');
    }

    public function getNombreAttribute()
    {
        return trim($this->attributes['Nombre']);
    }
    public function getNombreMINSAAttribute()
    {
        return trim($this->attributes['NombreMINSA']);
    }
}
