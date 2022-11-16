<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;

class FactCatalogoServicio extends ModelSIGH {

    protected $table = 'FactCatalogoServicios';
    protected $primaryKey = 'IdProducto';

    protected $fillable = [
        'IdProducto',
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
}
