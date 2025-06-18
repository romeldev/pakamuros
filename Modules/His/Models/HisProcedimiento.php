<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Modules\ConsultaExterna\Models\HisLab;

class HisProcedimiento extends ModelBase
{
    protected $table = 'HisProcedimientos';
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
        "ValorNumericoLabs",
    ];

    public $casts = [
        'IdHis'     => 'integer',
        'Orden'     => 'integer',
        'IdHisLab'  => 'integer',
        'IdHisLab2' => 'integer',
        'IdHisLab3' => 'integer',
    ];


    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'Codigo', 'CodigoHis')->withDefault();
    }

    public function actividadHis()
    {
        return $this->hasOne(ActividadHis::class, 'Codigo', 'Codigo');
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

    public function getLabsNumericosAttribute(){
        return explode(';', $this->ValorNumericoLabs);
    }

}
