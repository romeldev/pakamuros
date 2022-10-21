<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecetaRequest extends FormRequest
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
        $rules = [
            'IdServicio' => 'required',
            'IdMedico' => 'required',
            'IdCuenta' => 'required',
        ];

        if($this->validateAtLasOneReceta()==false) {
            $rules['some_receta'] = 'required';
        }

        if( isset($this['rayos.detalles'][0]) ){
            $rules = array_merge($rules, $this->generateRules('rayos'));
        }

        if( isset($this['ecografiaO.detalles'][0]) ){
            $rules = array_merge($rules, $this->generateRules('ecografiaO'));
        }

        if( isset($this['ecografiaG.detalles'][0]) ){
            $rules = array_merge($rules, $this->generateRules('ecografiaG'));
        }
        
        if( isset($this['tomografia.detalles'][0]) ){
            $rules = array_merge($rules, $this->generateRules('tomografia'));
        }

        if( isset($this['patologia.detalles'][0]) ){
            $rules = array_merge($rules, $this->generateRules('patologia'));
        }

        if( isset($this['anatomia.detalles'][0]) ){
            $rules = array_merge($rules, $this->generateRules('anatomia'));
        }

        if( isset($this['banco.detalles'][0]) ){
            $rules = array_merge($rules, $this->generateRules('banco'));
        }

        if( isset($this['farmacia.detalles'][0]) ){
            $rulesFarm = $this->generateRules('farmacia');

            $rules = array_merge($rules, $rulesFarm);
        }

        return $rules;
    }

    public function validateAtLasOneReceta()
    {
        if(
            isset($this['rayos.detalles'][0])
            || isset($this['ecografiaO.detalles'][0])
            || isset($this['ecografiaG.detalles'][0])
            || isset($this['tomografia.detalles'][0])
            || isset($this['patologia.detalles'][0])
            || isset($this['anatomia.detalles'][0])
            || isset($this['banco.detalles'][0])
            || isset($this['farmacia.detalles'][0])
        ){
            return true;
        }else{
            return false;
        }
    }

    public function generateRules($context): array
    {
        $rules["$context.IdPuntoCarga"] = [ 'required' ];
        $rules["$context.detalles"] = [ 'required', 'array', 'min:1' ];
        $rules["$context.detalles.*.IdItem"] = [ 'required' ];
        $rules["$context.detalles.*.IdDiagnostico"] = [ 'required' ];
        $rules["$context.detalles.*.Cantidad"] = [ 'required', 'integer', 'gt:0' ];
        return $rules;
    }
}
