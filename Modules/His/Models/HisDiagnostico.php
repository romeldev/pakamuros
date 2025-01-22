<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Diagnostico;
use Modules\Common\Models\TipoDocumento;
use Modules\ConsultaExterna\Models\HisLab;

class HisDiagnostico extends ModelBase
{
    protected $table = 'HisDiagnosticos';
    protected $primaryKey   = "Id";
    public $timestamps      = false;

    protected $fillable = [
        "IdHis",
        "Codigo",
        "TipoDx",
        //"IdSubclasificacionDx",
        "Orden",
        "IdHisLab",
        "IdHisLab2",
        "IdHisLab3",
        "TipoItem",
        "CodigoLote"
    ];

    public $casts = [
        'IdHis'     => 'integer',
        'Orden'     => 'integer',
        //'IdSubclasificacionDx' => 'integer',
        'IdHisLab'  => 'integer',
        'IdHisLab2' => 'integer',
        'IdHisLab3' => 'integer',
    ];
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                'text'  => $item->Codigo,


            ];
        });
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'Codigo', 'codigoCIEsinPto')->withDefault();
    }
    /*public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }*/

    public function hisLab(){
        return $this->belongsTo(HisLab::class,'IdHisLab','Id');
    }

    public function hisLab2(){
        return $this->belongsTo(HisLab::class,'IdHisLab2','Id');
    }

    public function hisLab3(){
        return $this->belongsTo(HisLab::class,'IdHisLab3','Id');
    }


}
