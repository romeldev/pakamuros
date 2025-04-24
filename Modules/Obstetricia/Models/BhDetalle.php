<?php

namespace Modules\Obstetricia\Models;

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

    public function balance(){
        return $this->belongsTo(BalanceHidrico::class, 'IdBalanceHidrico', 'IdBalanceHidrico');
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

    public function saveData($request)
    {   
        $this->IdBalanceHidrico = $request->IdBalanceHidrico;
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

    public function saveIdParametro($request){

        $this->IdParametro = $request->IdParametro;
        $this->Fecha = now();
        $turnos = $request->Turno ? [$request->Turno] : ['M','T','N'];
        $insert = [];
        $fecha = now();
        $IdUsuario = userId();
        $descripcion = $this->Parametro->Nombre;
        $peso = $request->Peso;

        if( $request->IdParametro == BalanceHidricoParametro::OXIDACION){
            $valor = ($peso * 5) / 4;
            foreach ($turnos as $turno) {

                BhDetalle::create([
                    'IdBalanceHidrico' => $request->IdBalanceHidrico,
                    'IdParametro' => $request->IdParametro,
                    'Descripcion' => $descripcion,
                    'Valor' => $turno == 'N' ? $valor * 2 : $valor,
                    'Turno' => $turno,
                    'Fecha' => $fecha,
                    'IdUsuario' => $IdUsuario
                ]);
                /*$this->IdParametro = $request->IdParametro;
                $this->IdBalanceHidrico = $request->IdBalanceHidrico;
                $this->Descripcion = $descripcion;
                $this->Fecha = now();
                $this->IdUsuario = userId();
                $this->Turno = $turno;
                $this->Valor = $turno == 'N' ? $valor * 2 : $valor;
                $this->save();*/
                /*$insert[] = [
                    'IdBalanceHidrico' => $request->IdBalanceHidrico,
                    'IdParametro' => $request->IdParametro,
                    'Descripcion' => $descripcion,
                    'Valor' => $turno == 'N' ? $valor * 2 : $valor,
                    'Turno' => $turno,
                    'Fecha' => $fecha,
                    'IdUsuario' => $IdUsuario

                ];*/
            }
            //BhDetalle::insert($insert);
        }

        if($request->IdParametro == BalanceHidricoParametro::BASALES){

            if($request->EsPediatrico == 'true'){
                if($peso < 10){
                    $valor =  ($peso * 33) / 4;
                } 
                else if($peso > 10 && $peso <= 50){
                    $valor = ($request->Sc * 400)/4; 
                } 
            }else{
                $valor = ($peso * 12)/4;
            }

            foreach ($turnos as $turno) {

                BhDetalle::create([
                    'IdBalanceHidrico' => $request->IdBalanceHidrico,
                    'IdParametro' => $request->IdParametro,
                    'Descripcion' => $descripcion,
                    'Valor' => $turno == 'N' ? $valor * 2 : $valor,
                    'Turno' => $turno,
                    'Fecha' => $fecha,
                    'IdUsuario' => $IdUsuario
                ]);
            }
        }

    }

}

