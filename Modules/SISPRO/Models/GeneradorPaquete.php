<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use Illuminate\Support\Facades\DB;

class GeneradorPaquete extends ModelSISPRO {

    protected $table = 'generador_paquete';

    protected $primaryKey =  'IdGenerador';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdGenerador',
        'Anio',
        'Mes',
        'Numero',
    ];

    protected $casts = [
        'IdGenerador' => 'integer',
    ];

    public static function data()
    {
        $generator = self::find(1);
        if($generator==null) {
            DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.self::tableName().' ON');
            $generator = self::create([
                'IdGenerador' => 1,
                'Anio' => date('Y'),
                'Mes' => date('m'),
                'Numero' => '00000'
            ]);
            DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.self::tableName().' OFF');
        }
        return $generator;
    }

    public static function next(): GeneradorPaquete
    {
        $generator = self::data();

        dd($generator);

        // si cambia de mes o anio se actualizan los mismo y se reinicia el numero
        // if($generator->Anio!==date('Y') || $generator->Mes!==date('m')) {
        //     $generator->Anio = date('Y');
        //     $generator->Mes = date('m');
        //     $generator->Numero = '00000';
        // }

        $generator->Numero = str_pad( intval($generator->Numero) + 1, 5, '0', STR_PAD_LEFT);
        $generator->save();
        return $generator;
    }


    public function nombre()
    {
        $nombre = implode('', [
            self::codigoRenaes(),
            $this->Anio,
            $this->Mes,
            $this->Numero
        ]);

        return $nombre;
    }

    public static function codigoRenaes()
    {
        $codigo = parametro(280); //'COD RENAES'
        $codigo = str_pad($codigo, 8, '0', STR_PAD_LEFT);
        return $codigo;
    }

}
