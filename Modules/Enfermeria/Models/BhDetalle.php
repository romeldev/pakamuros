<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;

class BhDetalle extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'EnfBhDetalle';

    protected $primaryKey = 'IdBhDetalle';

    public $timestamps = false;
    

    protected $fillable = [
        'IdBalanceHidrico',
        'IdParametro',
        'Descripcion',
        'Valor',
        'Turno',
        'Fecha',
        'IdUsuario'
    ];

    protected $casts = [
        'IdBalanceHidrico' => 'integer',
        'IdParametro' => 'integer',
        'Descripcion' => 'string',
        'Fecha' => 'datetime',
        'IdUsuario' => 'integer',
    ];

    public function parametro()
    {
        return $this->belongsTo(BalanceHidricoParametro::class, 'IdParametro','IdParametro');
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado');
    }

    public function getTurnoNumericAttribute(){
        switch ($this->Turno) {
            case 'M':
                return 0;
                break;
            case 'T':
                return 1;
                break;
            case 'N':
                return 2;
                break;
            
        }
    }

    public function saveData($IdBalanceHidrico,$request)
    {   
        
        

        $this->IdBalanceHidrico = $IdBalanceHidrico;
        $this->IdParametro = $request->IdParametro;
        $parametro = $this->Parametro;
        if ($this->Parametro->Editable) {
            $this->Descripcion = $request[$parametro->Codigo];
        }else {
            $this->Descripcion = $parametro->Nombre;
        }
        $this->Turno = $request->Turno;
        $this->Valor = $request->Valor;
        $this->Fecha = now();
        $this->IdUsuario = userId();
        $this->save();
        return $this;
    }

}

