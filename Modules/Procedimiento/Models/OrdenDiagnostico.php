<?php

namespace Modules\Procedimiento\Models;

use App\Models\ModelBase;

class OrdenDiagnostico extends ModelBase {

    protected $table = 'SISJAEN.dbo.ProcOrdenDiagnosticos';

    protected $primaryKey = 'IdOrdenDiagnostico';
    public $timestamps = false;


    protected $fillable = [
        'IdOrden',
        'IdDiagnostico',
        'IdClasificacionDx',
        'IdSubClasificacionDx',
    ];




}