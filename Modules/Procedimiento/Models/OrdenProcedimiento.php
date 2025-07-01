<?php

namespace Modules\Procedimiento\Models;

use App\Models\ModelBase;

class OrdenProcedimiento extends ModelBase {

    protected $table = 'SISJAEN.dbo.ProcOrdenProcedimientos';

    protected $primaryKey = 'IdOrdenProcedimento';
    public $timestamps = false;


    protected $fillable = [
        'IdOrden',
        'IdProducto',
        'IdDiagnostico',
        'CantidadSolicitada',
        'CantidadEjecutada',
        'Observacion',
        'IdResponsable',
        'FechaRegistro',
        'Resultado',
    ];

    protected $casts = [
        'FechaRegistro' => 'datetime',
        'IdOrden' => 'integer',
    ];




}