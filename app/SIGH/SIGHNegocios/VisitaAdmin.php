<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHModels\Enfermeria\CatalogoVariable;
use App\SIGH\SIGHModels\Enfermeria\ValorCombo;
use App\SIGH\SIGHModels\Enfermeria\Variable;
use App\SIGH\SIGHModels\Enfermeria\Visita;
use Carbon\Carbon;

class VisitaAdmin extends Visita {

    public $request;

    public $isNew = false;

    public function saveData($request)
    {
        $this->request = $request;

        if(!$request->IdVisita){
            $this->isNew = true;
            $ultimaVisita = Visita::where('IdCuentaAtencion', $request->IdCuenta)->orderBy('IdVisita', 'desc')->first();
            $this->IdVisita = $ultimaVisita? $ultimaVisita->IdVisita+1: 1;
        }

        $this->IdCuentaAtencion = $request->IdCuenta;
        $this->FechaHoraVisita = $request->Fecha;
        $this->IdServicio = $request->IdServicio;
        $this->Observaciones = $request->Observaciones;
        $this->IdCama = $request->IdCama?? 0;
        $this->IdEmpleadoEnfermera = $request->IdEmpleado;
        $this->IngresoValorizacion = $request->IngresoValorizacion?? false;
        $this->save();

        if($this->isNew==false){
            $d1 = $this->valoresCombo()->delete();
            $d2 = $this->variables()->delete();
            // dd($d1, $d2);
        }

        if($this->IngresoValorizacion){
            $this->saveVariables();
        }
        return $this;
    }

    public function saveVariables()
    {
        $htmlVariables = collect($this->request->Variables);
        $catVariables = CatalogoVariable::all();


        $variables = [];
        $valoresCombo = [];

        foreach($htmlVariables as $key => $valor)
        {
            $IdVariable = explode('-', $key)[1];
            $catVariable = $catVariables->firstWhere('IdVariable', $IdVariable);

            if($catVariable->Tipo!=CatalogoVariable::TIPO_MULTIPLE){
                $variables[] = new Variable([
                    'IdVariable' => $IdVariable,
                    'VariableDato' => str_replace("\\", '', $valor),
                ]);
            }else{
                $variables[] = new Variable([
                    'IdVariable' => $IdVariable,
                    'VariableDato' => null,
                ]);

                foreach($valor as $valorCombo){
                    $valoresCombo[] = new ValorCombo([
                        'IdVariable' => $IdVariable,
                        'IdValorCombo' => $valorCombo,
                    ]);
                }
            }
        }

        $this->variables()->saveMany($variables);
        $this->valoresCombo()->saveMany($valoresCombo);

        // dd('variables', $this->variables->toArray());
        // dd('valoresCombo', $this->valoresCombo->toArray());
    }
}
