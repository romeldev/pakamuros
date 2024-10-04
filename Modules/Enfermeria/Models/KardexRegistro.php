<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class KardexRegistro extends ModelBase {

    use \Awobaz\Compoships\Compoships;
    protected $table = 'EnfKardexRegistros';
    protected $primaryKey = 'IdRegistro';
    public $timestamps = false;

    protected $fillable = [
        'IdKardex',
        'TipoRecurso',
        'Edad',
        'Peso',
        'IdFuenteFinanciamiento',
        'IdTipoFinanciamiento',
        'CodigoAsegurado',
        'Diagnosticos',
        'GradoDependencia',
        'Dieta',
    ];

    protected $casts = [
        'IdKardex' => 'integer',
        'IdRecurso' => 'integer',
        'IdItem' => 'integer',
        'IdEmpleado' => 'integer',
        'Fecha' => 'datetime',
        'Cantidad' => 'integer',
    ];

    public function saveData($request)
    {
        $this->IdKardex = $request->IdKardex;
        $this->TipoRecurso = $request->TipoRecurso;
        $this->IdRecurso = $request->IdRecurso;
        $this->IdItem = $request->IdItem;
        $this->IdEmpleado = $request->IdEmpleado;
        $this->Fecha = $request->Fecha;
        $this->Hora = $request->Hora;
        $this->Cantidad = $request->Cantidad;
        $this->save();
        // dd('KardexRegistro', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}

