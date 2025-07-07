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
        'IdSubclasificacionDx',
        'IdOrdenDx',
    ];

    protected $casts = [
        'IdDiagnostico' => 'integer',
        'IdClasificacionDx' => 'integer',
        'IdSubclasificacionDx' => 'integer',
    ];

    public function orden()
    {
        return $this->belongsTo(Orden::class, 'IdOrden', 'IdOrden');
    }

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

    public function saveData($request)
    {   
        $this->IdOrden = $request->IdOrden;
        $this->IdClasificacionDx = $request->IdClasificacionDx;
        if(!$request->IdOrdenDiagnostico){
            $this->IdDiagnostico = $request->IdDiagnostico;
        }
        $this->IdSubclasificacionDx = $request->IdSubClasificacionDx;
        $this->IdOrdenDx = $request->IdOrdenDx;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        return true;
    }


}