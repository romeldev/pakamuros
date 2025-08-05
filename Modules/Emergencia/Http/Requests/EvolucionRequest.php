<?php

namespace Modules\Emergencia\Http\Requests;

use App\Rules\MedicoPerteneceAlServicio;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;

class EvolucionRequest extends FormRequest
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
            'IdAtencion' => 'required|integer',
            'IdServicio' => 'required|integer',
            'SecuenciaEstancia' => 'required|integer',
            // 'IdMedico' => ['required', 'integer', new MedicoPerteneceAlServicio($this->IdServicio) ],
            'IdMedico' => ['required', 'integer'],
            'Fecha' => 'required|date',
            'EFGeneral' => 'required',

            'IdSignoVital' => 'required|integer',
            // 'SignosVitales.Temp' => 'required|numeric|gte:0',
            // 'SignosVitales.Presion' => 'required|regex:/^\d{3}\/\d{2,3}$/',
            // 'SignosVitales.Fc' => 'required|numeric|gte:0',
            // 'SignosVitales.Fr' => 'required|numeric|gte:0',
            // 'SignosVitales.Sato2' => 'required|numeric|gte:0',
            // 'SignosVitales.Peso' => 'required|numeric|gte:0',
            // 'SignosVitales.Talla' => 'required|numeric|gte:0',
        ];

        $atencion = Atencion::with(['evoluciones'])->find($this->IdAtencion);

        if(($atencion->evoluciones->count()==0 || $atencion->evoluciones->sortBy('IdEvolucion')->first()->IdEvolucion==$this->IdEvolucion) && $atencion->IdTipoServicio == TipoServicio::EMERGENCIA){
            $rules['Motivo'] = 'required|max:1000';
            $rules['TiempoEnfermedad'] = 'required';
            $rules['Relato'] = 'required';
            $rules['Antecedentes'] = 'required';
        }else {
            $rules['Subjetivo'] = 'required';
            $rules['Apreciacion'] = 'required';
            $rules['EstadoEvolucion'] = 'required';
            $rules['Pronostico'] = 'required';
        }

        //validar que almenos dos items del examen fisico esten llenos
        if($this->someOneEF()==0) {
            $rules['ExamenFisico'] = 'required';
        }

        // validacion funciones biologicas
        /*
        $rules['FuncionesBiologicas'] = ['required', 'array'];
        $rules['FuncionesBiologicas.Apetito']    = ['required'];
        $rules['FuncionesBiologicas.Sed']        = ['required'];
        $rules['FuncionesBiologicas.Orina']      = ['required', 'array', 'min:1'];
        $rules['FuncionesBiologicas.Orina.*']    = ['required'];
        $rules['FuncionesBiologicas.Deposicion'] = ['required', 'array', 'min:1'];  
        $rules['FuncionesBiologicas.Deposicion.*'] = ['required'];
        $rules['FuncionesBiologicas.Suenio']     = ['required'];*/

        return $rules;
    }

    public function someOneEF() {
        $items = collect([
            ['value' => trim($this['EFRespiratorio'])],
            ['value' => trim($this['EFCardiovascular'])],
            ['value' => trim($this['EFAbdomen'])],
            ['value' => trim($this['EFNeurologico'])],
            ['value' => trim($this['EFGenitourinario'])],
            ['value' => trim($this['EFLocomotor'])],
        ]);

        return $items->where('value', '!=', '')->count();
    }

    public function messages()
    {
        return [
            'ExamenFisico.required' => 'Debe ingresar al menos dos items del examen fisico.',

            'FuncionesBiologicas.Apetito.required' => 'El campo apetito es obligatorio.',
            'FuncionesBiologicas.Sed.required' => 'El campo sed es obligatorio.',
            'FuncionesBiologicas.Orina.required' => 'El campo orina es obligatorio.',
            'FuncionesBiologicas.Deposicion.required' => 'El campo deposición es obligatorio.',
            'FuncionesBiologicas.Suenio.required' => 'El campo sueño es obligatorio.',
        ];
    }
}
