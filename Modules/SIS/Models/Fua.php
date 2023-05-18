<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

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
        // $this->save();

        dd('update number', $this->FuaUltimoGenerado);
    }
}
