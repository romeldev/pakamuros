<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\SIGHModels\Enfermeria\catalogoVariable;
use App\SIGH\SIGHModels\Enfermeria\Variable;
use Illuminate\Foundation\Http\FormRequest;

class VisitaRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $catVariables = CatalogoVariable::all();

        $rules = [
            'IdCuenta' => 'required',
            'Fecha' => 'required|date',
            'IdServicio' => 'required',
            'IdEmpleado' => 'required',
            'IngresoValorizacion' => 'required|boolean',
            // 'IdCama' => 'required',
            // 'Observaciones' => 'required',
        ];

        foreach($catVariables as $cVariable)
        {
            $varKey = "Variables.var-$cVariable->IdVariable";

            if($cVariable->EsDatoObligatorio){
                $rules[$varKey][] = 'required';
            }else {
                $rules[$varKey][] = 'nullable';
            }

            // if($cVariable->IdVariable==21){
            //     dd($cVariable->Tipo = CatalogoVariable::TIPO_MULTIPLE, $cVariable->toArray());
            // }

            if($cVariable->Tipo == CatalogoVariable::TIPO_CHECK){
                $rules[$varKey][] = 'boolean';
            }else if($cVariable->Tipo == CatalogoVariable::TIPO_ENTERO) {
                $rules[$varKey][] = 'integer';
            }else if($cVariable->Tipo == CatalogoVariable::TIPO_DOUBLE) {
                $rules[$varKey][] = 'numeric';
            }else if($cVariable->Tipo == CatalogoVariable::TIPO_COMBO) {
                $rules[$varKey][] = 'integer';
            }else if($cVariable->Tipo == CatalogoVariable::TIPO_MULTIPLE) {
                $rules[$varKey][] = 'array';
            }else {
                $rules[$varKey][] = 'string';
            }

            if($cVariable->TieneRango){
                $rules[$varKey][] = "min:$cVariable->RangoInicial";
                $rules[$varKey][] = "max:$cVariable->RangoFinal";
            }
        }

        return $rules;
    }
}
