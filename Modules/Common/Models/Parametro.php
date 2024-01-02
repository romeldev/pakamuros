<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class Parametro extends ModelSIGH {

    protected $table = "Parametros";

    protected $primaryKey = 'IdParametro';

    public $incrementing = false;

    protected $fillable = [
        'IdParametro',
        'Tipo',
        'Codigo',
        'ValorTexto',
        'ValorInt',
        'ValorFloat',
        'Descripcion',
        'Grupo',
    ];

    protected $casts  = [
        'ValorInt' => 'integer',
        'ValorFloat' => 'float',
    ];

    public static function findKey($key)
    {
        $parts = explode('.', $key);
        $param = Parametro::where('Tipo', $parts[0])->where('Codigo', $parts[1])->first();
        return $param? $param->ValorTexto: null;
    }



    public function saveData($request)
    {
        if($this->IdParametro==null) {
            $lastParam = Parametro::orderBy('IdParametro', 'desc')->first();
            $this->IdParametro = $lastParam? $lastParam->IdParametro + 1: 1;
        }

        $this->Tipo = $request->Tipo;
        $this->Codigo = $request->Codigo;
        $this->ValorTexto = $request->ValorTexto;
        $this->ValorInt = $request->ValorInt;
        $this->ValorFloat = $request->ValorFloat;
        $this->Descripcion = $request->Descripcion;
        $this->Grupo = $request->Grupo;
        $this->save();
        // dd('parametro', $this->toArray());
        return $this;
    }
}
