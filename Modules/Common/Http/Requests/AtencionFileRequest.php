<?php

namespace Modules\Common\Http\Requests;

use App\Rules\AtencionFileRule;
use Illuminate\Foundation\Http\FormRequest;

class AtencionFileRequest extends FormRequest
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
            'IdCuenta'      => 'required|integer',
            'IdPuntoCarga'  => 'nullable|integer',
            'IdReceta'      => $this->tieneReceta == 'true' ? 'required|integer|exists:sigh.dbo.RecetaCabecera,idReceta' : 'nullable',
            'fileName'      => 'required|string',
            'file'          => ['required', 'file', new AtencionFileRule($this->IdCuenta, $this->IdPuntoCarga, $this->fileName)]
        ];

        return $rules;
    }

    public function attributes()
    {
        return [
            'IdCuenta'      => 'Cuenta',
            'IdPuntoCarga'  => 'Punto de Carga',
            'IdReceta'      => 'N°Receta',
            'fileName'      => 'Nombre del Archivo',
            'file'          => 'Archivo'
        ];
    }
}
