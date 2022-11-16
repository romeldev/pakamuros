<?php

namespace App\SIGH\SIGHModels\Maestra;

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
        'NoCubreSIS',
    ];

}
