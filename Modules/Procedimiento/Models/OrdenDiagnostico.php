<?php

namespace Modules\Procedimiento\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\OrdenDx;

class OrdenDiagnostico extends ModelBase {

    protected $table = 'SISJAEN.dbo.ProcOrdenDiagnosticos';

    protected $primaryKey = 'IdOrdenDiagnostico';
    public $timestamps = false;


    protected $fillable = [
        'IdOrden',
        'IdDiagnostico',
        'IdClasificacionDx',
        'IdSubClasificacionDx',
        'IdOrdenDx',
    ];

     public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function clasificacionDx()
    {
        return $this->belongsTo(ClasificacionDx::class, 'IdClasificacionDx', 'IdClasificacionDx')->withDefault();
    }

    public function ordenDx()
    {
        return $this->belongsTo(OrdenDx::class, 'IdOrdenDx', 'IdOrdenDx')->withDefault();
    }




}