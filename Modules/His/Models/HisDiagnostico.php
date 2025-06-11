<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Diagnostico;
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
        "Orden",
        "IdHisLab",
        "IdHisLab2",
        "IdHisLab3",
        "TipoItem",
        "CodigoLote",
        "ValorNumericoLabs"
    ];

    public $casts = [
        'IdHis'     => 'integer',
        'Orden'     => 'integer',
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
        return $this->belongsTo(Diagnostico::class, 'Codigo', 'CodigoHis')->withDefault();
    }

    public function actividadHis()
    {
        return $this->hasOne(ActividadHis::class, 'Codigo', 'Codigo');
    }

    public function hisLab(){
        return $this->belongsTo(HisLab::class,'IdHisLab','Id')->withDefault();
    }

    public function hisLab2(){
        return $this->belongsTo(HisLab::class,'IdHisLab2','Id')->withDefault();
    }

    public function hisLab3(){
        return $this->belongsTo(HisLab::class,'IdHisLab3','Id')->withDefault();
    }

    public function getLabsNumericosAttribute(){
        return explode(';', $this->ValorNumericoLabs);
    }


}
