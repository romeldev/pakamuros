<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\OrdenDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;

class AtencionDiagnostico extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'AtencionesDiagnosticos';

    protected $primaryKey = 'IdAtencionDiagnostico';

    protected $fillable = [
        'IdAtencion',
        'IdClasificacionDx',
        'IdDiagnostico',
        'IdSubclasificacionDx',
        'labConfHIS',
        'GrupoHIS',
        'SubGrupoHIS',
        'idordenDx',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdClasificacionDx' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
        'idordenDx' => 'boolean',
    ];

    protected $attributes = [
        'GrupoHIS' => 0,
        'SubGrupoHIS' => 0,
    ];

    // public function getIdOrdenAttribute()
    // {
    //     return $this->idordenDx;
    // }

    // public function setIdOrdenAttribute($value)
    // {
    //     $this->attributes['idordenDx'] = $value;
    // }

    // public function getIdTipoAttribute()
    // {
    //     return $this->IdSubclasificacionDx;
    // }

    // public function setIdTipoAttribute($value)
    // {
    //     $this->attributes['IdSubclasificacionDx'] = $value;
    // }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function tipo()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function clasificacionDx()
    {
        return $this->belongsTo(ClasificacionDx::class, 'IdClasificacionDx', 'IdClasificacionDx')->withDefault();
    }

    public function ordenDx()
    {
        return $this->belongsTo(OrdenDx::class, 'idordenDx', 'IdOrdenDx')->withDefault();
    }

    public function orden()
    {
        return $this->belongsTo(OrdenDx::class, 'idordenDx', 'IdOrdenDx')->withDefault();
    }

    public function getTipoIEAttribute()
    {
        if( in_array($this->IdClasificacionDx, [ClasificacionDx::ATENCION_CONSULTA_EXTERNA, ClasificacionDx::INGRESO_HOSPITALIZACION_EMERGENCIA])){
            return 'I';
        }else if(in_array($this->IdClasificacionDx, [ClasificacionDx::EGRESO_HOSPITALIZACION_EMERGENCIA])) {
            return 'E';
        }
        return null;
    }

    public function getIdSubClasificacionDxAttribute()
    {
        return $this->attributes['IdSubclasificacionDx'];
    }

    public function setIdSubClasificacionDxAttribute($value)
    {
        $this->attributes['IdSubclasificacionDx'] = $value;
    }

    public function getIdOrdenDxAttribute()
    {
        return $this->attributes['idordenDx'];
    }

    public function setIdOrdenDxAttribute($value)
    {
        $this->attributes['idordenDx'] = $value;
    }

    public function getGrupoHisAttribute()
    {
        return $this->attributes['GrupoHIS'];
    }

    public function setGrupoHisAttribute($value)
    {
        $this->attributes['GrupoHIS'] = $value;
    }

    public function saveData($request)
    {
        $this->IdAtencion = $request->IdAtencion;
        $this->IdClasificacionDx = $request->IdClasificacionDx;
        $this->IdDiagnostico = $request->IdDiagnostico;
        $this->IdSubClasificacionDx = $request->IdSubClasificacionDx;
        $this->LabConfHis = $request->LabConfHis;
        // $this->GrupoHis = $request->GrupoHis;
        // $this->SubGrupoHis = $request->SubGrupoHis;
        $this->IdOrdenDx = $request->IdOrdenDx;
        $this->save();
        // dd('atencionDiagnostico', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        return true;
    }
}
