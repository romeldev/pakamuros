<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;
use Modules\SISPRO\Models\FuaTmp;

class Fua extends ModelEXT {

    protected $table = 'SisFua';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'FuaDisa',
        'FuaLote',
        'FuaNumeroInicial',
        'FuaNumeroFinal',
        'FuaUltimoGenerado',
    ];

    protected $casts = [

    ];

    public function getNextNumberAttribute()
    {
        return str_pad($this->FuaUltimoGenerado+1, 8, '0', STR_PAD_LEFT);
    }

    public function updateNextNumber()
    {
        $this->FuaUltimoGenerado = str_pad($this->FuaUltimoGenerado+1, 8, '0', STR_PAD_LEFT);
        $this->save();
    }

    public static function next(): object
    {
        $data = null;
        // antes de generar un nuevo numero verificar si existe un numero en la tabla temporal para reutilizar
        $fuaTmp = FuaTmp::where('Lote', date('y'))->orderBy('Numero', 'asc')->first();

        if($fuaTmp){
            $data = [
                'Disa' => $fuaTmp->Disa,
                'Lote' => $fuaTmp->Lote,
                'Numero' => $fuaTmp->Numero,
            ];
            $fuaTmp->delete();
        }else{
            $fua = Fua::first();
            // $fua->FuaUltimoGenerado = str_pad(intval($fua->FuaUltimoGenerado)+1, 8, '0', STR_PAD_LEFT);
            $data = [
                'Disa' => $fua->FuaDisa,
                'Lote' => $fua->FuaLote,
                'Numero' => $fua->FuaUltimoGenerado,
            ];
            // $fua->save();
        }

        return (object) $data;
    }

    public static function updateNext()
    {
        $fua = Fua::first();
        $fua->FuaUltimoGenerado = str_pad(intval($fua->FuaUltimoGenerado)+1, 8, '0', STR_PAD_LEFT);
        $fua->save();
        return $fua;
    }
}
