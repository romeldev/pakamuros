<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Modules\ConsultaExterna\Models\HisLab;

class OtraActividad extends ModelBase
{
    protected $table = 'OtrasActividades';
    protected $primaryKey   = "Id";
    public $timestamps      = false;

    protected $fillable = [
        "IdAtencion",
        "IdProducto",
        "IdSubclasificacionDx",
        "IdHisLab",
        "IdHisLab2",
        "IdHisLab3",
        "IdResponsable",
        "FechaRegistro",
        "ValorNumericoLabs",
    ];

    public $casts = [
        'IdAtencion'=> 'integer',
        'IdProducto'=> 'integer',
        'IdSubclasificacionDx'=> 'integer',
        'IdHisLab'  => 'integer',
        'IdHisLab2' => 'integer',
        'IdHisLab3' => 'integer',
        'IdResponsable' => 'integer',
        'FechaRegistro'=> 'datetime',
    ];


    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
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

    public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function getLabsNumericosAttribute(){
        return explode(';', $this->ValorNumericoLabs);
    }

    public function saveData($request){
        $this->IdAtencion   = $request->IdAtencion;
        $this->IdProducto   = $request->IdProducto;
        $this->IdSubclasificacionDx = $request->IdSubclasificacionDx;
        $this->IdHisLab     = $request->IdHisLab;
        $this->IdHisLab2    = $request->IdHisLab2;
        $this->IdHisLab3    = $request->IdHisLab3;
        $this->IdResponsable= auth()->id();
        $this->FechaRegistro= now();
        $this->ValorNumericoLabs = self::getValorNumericoLabs($request);
        $this->save();
        return $this;
    }

    public static function getValorNumericoLabs($request){
        if(isset($request->LabNumeric) || isset($request->Lab2Numeric) || isset($request->Lab3Numeric)){
            return implode(';', [$request->LabNumeric, $request->Lab2Numeric, $request->Lab3Numeric]);
        }
        return null;

    }
}
