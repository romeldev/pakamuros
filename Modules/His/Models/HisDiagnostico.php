<?php

namespace Modules\His\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Diagnostico;

class HisDiagnostico extends ModelSIGH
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
        "IdHisLab3"
    ];

    public $casts = [
        'IdHis'     => 'integer',
        'Orden'     => 'integer',
        'IdHisLab'  => 'integer',
        'IdHisLab2' => 'integer',
        'IdHisLab3' => 'integer',
    ];


    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'Codigo', 'codigoCIEsinPto')->withDefault();
    }



}
