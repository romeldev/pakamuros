<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Evolucion;

class EvolucionFuncionBiologica extends ModelBase {

    protected $table = "evolucion_funciones_biologicas";

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'IdEvolucion',
        'IdFuncionBiologica',
        'IdFbValor',
        'Resultado',
    ];

    protected $casts = [
        'IdEvolucion' => 'integer',
        'IdFuncionBiologica' => 'integer',
        'IdFbValor' => 'integer',
    ];

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion')->withDefault();
    }

    public function funcionBiologica()
    {
        return $this->belongsTo(FuncionBiologica::class, 'IdFuncionBiologica', 'Id');
    }

    public function FbValor()
    {
        return $this->belongsTo(FbValor::class, 'IdFbValor', 'Id');
    }

    public function saveData($request)
    {
        $this->IdEvolucion = $request->IdEvolucion;
        $this->IdFuncionBiologica = $request->IdFuncionBiologica;
        $this->IdFbValor = $request->IdFbValor;
        $this->Resultado = $request->Resultado;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
