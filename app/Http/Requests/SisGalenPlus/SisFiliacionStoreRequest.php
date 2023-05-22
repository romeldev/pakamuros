<?php

namespace App\Http\Requests\SisGalenPlus;

use Illuminate\Foundation\Http\FormRequest;

class SisFiliacionStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'idSiasis'  => ['required'],
            'Codigo'  => ['required'],
            'AfiliacionDisa'  => ['required'],
            'AfiliacionTipoFormato'  => ['required'],
            'AfiliacionNroFormato'  => ['required'],
            'AfiliacionNroIntegrante'  => ['nullable'],
            'DocumentoTipo'  => ['required'],
            'CodigoEstablAdscripcion'  => ['required'],
            'AfiliacionFecha'  => ['required','date'],
            'Paterno'  => ['required'],
            'Materno'  => ['required'],
            'Pnombre'  => ['required'],
            'Onombres'  => ['nullable'],
            'Genero'  => ['required'],
            'Fnacimiento'  => ['required','date'],
            'IdDistritoDomicilio'  => ['required'],
            'Estado'  => ['required'],
            //'Fbaja'  => ['nullable','date'],
            'DocumentoNumero'  => ['nullable'],
        ];
    }
}
