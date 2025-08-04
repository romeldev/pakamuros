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
        'Manual',
    ];

    protected $casts  = [
        'ValorInt' => 'integer',
        'ValorFloat' => 'float',
        'Manual' => 'boolean',
    ];

    public static function findKey($key)
    {
        $parts = explode('.', $key);
        $tipo = $parts[0];
        $codigo = $parts[1];

        $param = Parametro::where('Tipo', $tipo)->where('Codigo', $codigo)->first();
        return $param? $param->ValorTexto: null;
    }

    public function getClaveAttribute()
    {
        return $this->Tipo . '.' . $this->Codigo;
    }

    public function setClaveAttribute($value)
    {
        dd('set', $value);
    }

    public function getValorAttribute()
    {
        return $this->ValorTexto;
    }

    public function setValorAttribute($value)
    {
        $this->attributes['ValorTexto'] = $value;
    }

    public function scopeGetValues($query, array $parametros)
    {
        return $query->whereIn('IdParametro', $parametros)->get();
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


    public static function createByKey($key, $value = null, $description = null)
    {
        $parts = explode('.', $key);
        if(count($parts) != 2) {
            throw new \InvalidArgumentException("Invalid key format. Expected 'Tipo.Codigo'");
        }

        $tipo = $parts[0];
        $codigo = $parts[1];


        $exists = Parametro::where('Tipo', $tipo)
            ->where('Codigo', $codigo)
            ->first();

        if($exists) {
            throw new \RuntimeException("Parameter with key '{$key}' already exists with id '{$exists->IdParametro}'");
        }

        $parametro = new Parametro();
        $parametro->IdParametro = Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1;
        $parametro->Tipo = $tipo;
        $parametro->Codigo = $codigo;
        $parametro->ValorTexto = $value;
        $parametro->Descripcion = $description;
        $parametro->save();

        return $parametro;
    }

    public static function deleteByKey($key)
    {
        $parts = explode('.', $key);
        if(count($parts) != 2) {
            throw new \InvalidArgumentException("Invalid key format. Expected 'Tipo.Codigo'");
        }

        $tipo = $parts[0];
        $codigo = $parts[1];

        return Parametro::where('Tipo', $tipo)
            ->where('Codigo', $codigo)
            ->delete();
    }
}
