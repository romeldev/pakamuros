<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class KardexRegistro extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'enf_kardex_registros';

    protected $primaryKey = 'IdRegistro';

    public $timestamps = false;

    const ESTADO_SUSPENDIDO = 0;
    const ESTADO_ACTIVO = 1;

    protected $fillable = [
        'IdKardex',
        'TipoRecurso',
        'IdRecurso',
        'IdItem',
        'IdEmpleado',
        'Fecha',
        'Hora',
        'Cantidad',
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

