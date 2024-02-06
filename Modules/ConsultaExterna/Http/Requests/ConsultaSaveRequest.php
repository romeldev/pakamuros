<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Foundation\Http\FormRequest;

class ConsultaSaveRequest extends FormRequest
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
        return [
            'Gestante.AlturaUterina' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'Gestante.IdCondicionMaterna' => 'nullable|integer',
            'Gestante.FechaParto' => 'nullable|date:Y-m-d',
            'Gestante.FechaProbableParto' => 'nullable|date:Y-m-d',
            'Gestante.EdadGestacionalSemanas' => 'nullable|integer|gt:0',
            'Gestante.EdadGestacionalDias' => 'nullable|integer|gt:0',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $EdadGestacionalDias = $this->input('Gestante.EdadGestacionalDias');
            if ($EdadGestacionalDias && $EdadGestacionalDias > 6) {
                $validator->errors()->add('Gestante.EdadGestacionalDias', 'Pasado 6 días se debe ingresar en semanas');
            }
        });
    }
}
