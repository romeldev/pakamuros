<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;

class Generador extends ModelSISPRO {

    protected $table = 'generador';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'Disa',
        'Lote',
        'NumeroInicial',
        'NumeroFinal',
        'UltimoGenerado',
    ];

    protected $casts = [
    ];

    public function getNumeroAttribute()
    {
        return $this->UltimoGenerado;
    }

    public function ingrease($amount=1)
    {
        // $gen = Generador::firstOrCreate([
        //     'Disa' => '160',
        //     'Lote' => date('y'),
        // ],[
        //     'NumeroInicial' => '00000001',
        //     'NumeroFinal' => '99999999',
        //     'UltimoGenerado' => '00000000',
        // ]);

        $this->UltimoGenerado = str_pad(intval($this->UltimoGenerado)+$amount, 8, '0', STR_PAD_LEFT);
        return $this->UltimoGenerado;
    }

    public static function next($save=true)
    {
        $fua = Generador::first();
        $fua->ingrease();

        if($save) {
            $fua->save();
        }

        return $fua;
    }
}
