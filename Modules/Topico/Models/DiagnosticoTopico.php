<?php

namespace Modules\Topico\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\OrdenDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Modules\ConsultaExterna\Models\HisLab;

class DiagnosticoTopico extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'SIGH.dbo.TopicoDiagnosticos';

    protected $primaryKey = 'IdTopicoDiagnostico';

    protected $fillable = [
        'IdAtencion',
        'IdClasificacionDx',
        'IdDiagnostico',
        'IdSubclasificacionDx',

        'IdDiagnosticoOrden',
        'IdSubclasificacionDxOrden',

        'labConfHIS',
        'GrupoHIS',
        'SubGrupoHIS',
        'idordenDx',
        'IdHisLab',
        'IdHisLab2',
        'IdHisLab3',
        'ValorNumericoLabs',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdClasificacionDx' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
        'IdDiagnosticoOrden' => 'integer',
        'IdSubclasificacionDxOrden' => 'integer',
        'idordenDx' => 'integer',
        'IdHisLab' => 'integer',
        'IdHisLab2' => 'integer',
        'IdHisLab3' => 'integer',
    ];

    protected $attributes = [
        'GrupoHIS' => 0,
        'SubGrupoHIS' => 0,
    ];
    // Método para obtener los diagnósticos en formato DisplaySelect
    public function scopeDisplaySelect($builder, $idAtencion = null)
    {
        // Filtrar por IdAtencion si se proporciona
        if ($idAtencion) {
            $builder->where('IdAtencion', $idAtencion);
        }

        return $builder->get()->transform(function ($item) {
            // Concatenar CodigoCIE10 y Descripcion
            $text = $item->diagnostico->CodigoCIE10 . ' - ' . $item->diagnostico->Descripcion ?? 'Sin descripción';
            return [
                'value' => $item->IdDiagnostico,
                'text'  => $text, // Usar la descripción del diagnóstico
            ];
        });
    }
    public function getIdOrdenAttribute()
    {
        return $this->idordenDx;
    }

    public function setIdOrdenAttribute($value)
    {
        $this->attributes['idordenDx'] = $value;
    }

    public function getIdTipoAttribute()
    {
        return $this->IdSubclasificacionDx;
    }

    public function setIdTipoAttribute($value)
    {
        $this->attributes['IdSubclasificacionDx'] = $value;
    }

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
    
    public function hisLab()
    {
        return $this->belongsTo(HisLab::class, 'IdHisLab', 'Id')->withDefault();
    }

    public function hisLab2()
    {
        return $this->belongsTo(HisLab::class, 'IdHisLab2', 'Id')->withDefault();
    }

    public function hisLab3()
    {
        return $this->belongsTo(HisLab::class, 'IdHisLab3', 'Id')->withDefault();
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

    public function getIdClasificacionAttribute()
    {
        return $this->attributes['IdClasificacionDx'];
    }

    public function setIdClasificacionAttribute($value)
    {
        $this->attributes['IdClasificacionDx'] = $value;
    }

    public function getIdSubClasificacionAttribute()
    {
        return $this->attributes['IdSubclasificacionDx'];
    }

    public function setIdSubClasificacionAttribute($value)
    {
        $this->attributes['IdSubclasificacionDx'] = $value;
    }

    public function getGrupoHisAttribute()
    {
        return $this->attributes['GrupoHIS'];
    }

    public function setGrupoHisAttribute($value)
    {
        $this->attributes['GrupoHIS'] = $value;
    }

    public function getLabsNumericosAttribute(){
        return explode(';', $this->ValorNumericoLabs);
    }

    public function saveData($request)
    {   
        $this->IdAtencion = $request->IdAtencion;
        $this->IdClasificacionDx = $request->IdClasificacionDx;
        if(!$request->IdTopicoDiagnostico){
            $this->IdDiagnostico = $request->IdDiagnostico;
        }
        $this->IdDiagnosticoOrden = $request->IdDiagnosticoOrden;
        $this->IdSubClasificacionDxOrden = $request->IdSubClasificacionDxOrden;
        $this->IdSubClasificacionDx = $request->IdSubClasificacionDx;
        $this->labConfHIS   = $request->labConfHIS;
        $this->IdHisLab     = $request->IdHisLab;
        $this->IdHisLab2    = $request->IdHisLab2;
        $this->IdHisLab3    = $request->IdHisLab3;
        // $this->GrupoHis = $request->GrupoHis;
        // $this->SubGrupoHis = $request->SubGrupoHis;
        $this->IdOrdenDx = $request->IdOrdenDx;
        $this->ValorNumericoLabs = $this->getValorNumericoLabs($request);
        $this->save();
        // dd('atencionDiagnostico', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        return true;
    }

    public function getValorNumericoLabs($request){
        if($request->LabNumeric || $request->Lab2Numeric || $request->Lab3Numeric){
            return implode(';', [$request->LabNumeric, $request->Lab2Numeric, $request->Lab3Numeric]);
        }
        return null;

    }
}
