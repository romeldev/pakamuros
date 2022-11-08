<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHModels\Enfermeria\CatalogoVariable;
use App\SIGH\SIGHModels\Enfermeria\ValorCombo;
use App\SIGH\SIGHModels\Enfermeria\Variable;
use App\SIGH\SIGHModels\Enfermeria\Visita;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VisitaAdmin extends Visita {

    public $request;

    public $isNew = false;

    public function saveData($request)
    {
        $this->request = $request;

        $this->IdCuentaAtencion = $request->IdCuenta;
        $this->FechaHoraVisita = $request->Fecha;
        $this->IdServicio = $request->IdServicio;
        $this->Observaciones = $request->Observaciones;
        $this->IdCama = $request->IdCama?? 0;
        $this->IdEmpleadoEnfermera = $request->IdEmpleado;
        $this->IngresoValorizacion = $request->IngresoValorizacion?? false;

        if(!$request->IdVisita){
            $this->isNew = true;
            $ultimaVisita = Visita::where('IdCuentaAtencion', $request->IdCuenta)->orderBy('IdVisita', 'desc')->first();
            $this->IdVisita = $ultimaVisita? $ultimaVisita->IdVisita+1: 1;
            $this->save();
        }else{
            DB::connection('sigh')->table($this->getTable())
            ->where( $this->only('IdVisita', 'IdCuentaAtencion'))
            ->update([
                'FechaHoraVisita' => Carbon::parse($request->Fecha),
                'IdServicio' => $request->IdServicio,
                'Observaciones' => $request->Observaciones,
                'IdCama' => $request->IdCama?? 0,
                'IdEmpleadoEnfermera' => $request->IdEmpleado,
                'IngresoValorizacion' => $request->IngresoValorizacion?? false,
            ]);
            // $this->refresh();
        }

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

    public function deleteData()
    {
        $d1 = $this->valoresCombo()->delete();
        $d2 = $this->variables()->delete();
        $d3 = Visita::where( $this->only('IdVisita', 'IdCuentaAtencion') )->delete();
        // dd($d1, $d2, $d3);
        return $d3;
    }
}
