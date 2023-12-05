<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Facturacion\Models\CatalogoServicio;
use Modules\Facturacion\Models\TipoFinanciamiento as ModelsTipoFinanciamiento;

class AdmisionRequest extends FormRequest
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
            'IdProgramacion' => 'required',
            'IdTipoServicio' => 'required',
            'IdOrigenAtencion' => 'required',
            'IdEspecialidad' => 'required',
            'IdServicioIngreso' => 'required',
            'IdMedicoIngreso' => 'required',
            'FechaIngreso' => 'required|date',
            'IdTipoEdad' => 'required',
            'Edad' => 'required|integer|gte:0',

            'FechaIngreso' => 'required|date',
            'HoraInicio' => 'required',
            'HoraFin' => 'required',

            'IdFuenteFinanciamiento' => 'required',
            'IdTipoFinanciamiento' => 'required',

            'Paciente.IdPaciente' => 'required',

            'IdEstadoCuenta' => 'required',
            'IdEstadoAtencion' => 'required',
            'IdEstadoCita' => 'required',
            'IdProductoCita' => 'required',
        ];

        if($this->IdTipoFinanciamiento== TipoFinanciamiento::SIS) {
            $rules['Filiacion.IdSiaSis'] = 'required';
            $rules['Filiacion.CodigoAsegurado'] = 'required';
        }

        if($this->IdTipoReferenciaOrigen) {
            $rules['IdEstablecimientoOrigen'] = 'required';
            $rules['NroReferenciaOrigen'] = 'required';
            $rules['FechaReferencia'] = 'nullable|date';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                // Validar precio para el producto de admision
                $producto = CatalogoServicio::find($this->IdProductoCita);
                $tipoFinanciamiento = ModelsTipoFinanciamiento::find($this->IdTipoFinanciamiento);
                $precio = $producto->Precios()->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)->first();
                if($precio===null) {
                    $message = "No se encontro precio para el producto {$producto->Nombre} y el tipo de financiamiento {$tipoFinanciamiento->Descripcion}";
                    $validator->errors()->add('IdProductoCita', $message);
                    return;
                }
            });
        }
    }
}
