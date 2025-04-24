<?php

namespace Modules\Caja\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\FactIdenDoc;

class  ComprobanteStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $reqServSocialId = $this->get('TipoOperacionId') == 1 && $this->get('Exoneraciones') > 0 ? "required" : "nullable";

        return [
            "NroSerie"                  => "required",
            "NroComprobante"            => "required",
            "RazonSocial"               => "required",
            "RUC"                       => "required",
            "ImporteExonerado"          => "nullable",
            "PagoCuenta"                => "required",
            "SubTotal"                  => "required",
            "IGV"                       => "required",
            "Total"                     => "required",
            "Efectivo"                  => "required",
            "FechaCobranza"             => "nullable",
            "TipoCambio"                => "nullable",
            "Observaciones"             => "nullable|max:300",
            "IdTipoComprobante"         => "required",
            "IdCuentaAtencion"          => "nullable",
            "IdEstadoComprobante"       => "required",
            "IdGestionCaja"             => "required",
            "IdTipoPago"                => "required",
            "IdTipoOrden"               => "nullable",
            "Dctos"                     => "required",
            "IdPaciente"                => "nullable",
            "IdCajero"                  => "nullable",
            "idTurno"                   => "required",
            "idCaja"                    => "required",
            "idFormaPago"               => "required",
            "idFarmacia"                => "nullable",
            "Exoneraciones"             => "required",
            "IdUsuarioExonera"          => $reqServSocialId,
            "Adelantos"                 => "required",
            "idTipoFinanciamiento"      => "required",
            "detalles"                  => "array",
            "detalles.*.IdProducto"     => "required|numeric",
            "detalles.*.Cantidad"       => "required|gt:0|numeric",
            "detalles.*.PrecioUnitario" => "required|gt:0|numeric", //SERVICIOS
            // "detalles.*.Precio"         => [$isFarm ? "required" : "nullable", "gt:0", "numeric"], //FARMACIA
            "detalles.*.Total"          => "required|gt:0|numeric",
            //DATOS ADICIONALES
            "fact_doc_id_receptor"      => "required",
            "nro_doc_receptor"          => "required",
            "razon_social_receptor"     => "required",
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateIdenDoc($validator);
            // $this->validateTipoFinanciamientoDetalles($validator);
            $IdReceta = $this->input('IdReceta');
            $IdOrdenPago = $this->input('IdOrdenPago');
            if (isset($IdReceta)) {
                $receta = Receta::find($IdReceta);
                if (!$receta) {
                    $validator->errors()->add('IdReceta', 'La receta no existe en el sistema');
                }
                $comprobante = CajaComprobantePago::where('IdReceta', $IdReceta)->first();
                if (optional($comprobante)->EsValido) {
                    $validator->errors()->add('IdReceta', 'La receta ya fue facturada: ' . $comprobante->ComprobanteFMT);
                }
                if ($receta->IdPuntoCarga != 5) {
                    $this->validateServicios($validator);
                }
            }elseif(isset($IdOrdenPago)){

            }
        });
    }

    public function validateIdenDoc($validator)
    {
        $idenDocId = $this->get('fact_doc_id_receptor');
        $docNumber = $this->get('nro_doc_receptor');
        $facDoc = FactIdenDoc::where('id', $idenDocId)->first();
        if ($facDoc->type == 'number' && !is_numeric($docNumber)) {
            $validator->errors()->add('nro_doc_receptor', "El tipo de documento $facDoc->name debe ser numérico");
        }
        if ($facDoc->exact_length && strlen($docNumber) != $facDoc->length) {
            $validator->errors()->add('nro_doc_receptor', "El tipo de documento $facDoc->name debe tener $facDoc->length dígitos");
        }
        if (!$facDoc->exact_length && strlen($docNumber) > $facDoc->length) {
            $validator->errors()->add('nro_doc_receptor', "El tipo de documento $facDoc->name debe tener máximo $facDoc->length dígitos");
        }
    }

    public function validateServicios($validator)
    {
        $detalles = $this->input('detalles');
        $IdsItem = array_column($detalles, 'IdProducto');
        $cuenta = Atencion::where('IdCuentaAtencion', $this->input('IdCuentaAtencion'))->first();
        if (!$cuenta) return;
        $IdTipoFinanciamiento = $cuenta->IdTipoFinanciamiento;
        $Items = CatalogoServicio::whereIn('IdProducto', $IdsItem)
            ->with(['Precios' => function ($query) use ($IdTipoFinanciamiento) {
                return $query->where('Activo', true)->where('IdTipoFinanciamiento', $IdTipoFinanciamiento);
            }])->get();
        foreach ($detalles as $key => $detalle) {
            $item = $Items->where('IdProducto', $detalle['IdProducto'])->first();
            if (!$item) {
                $validator->errors()->add('detalles.' . $key . '.Codigo', 'El item no existe en el sistema');
            } else if (!$item->Precios->count()) {
                $validator->errors()->add('detalles. ' . $key . '.PrecioUnitario', 'El item no tiene precio registrado en el sistema');
            } else if (($detalle['PrecioUnitario'] ?? $detalle['Precio']) - $item->Precios->first()->PrecioUnitario != 0) {
                $validator->errors()->add('detalles.' . $key . '.PrecioUnitario', 'El precio del item no coincide con el financiamiento de la cuenta');
            }
        }
    }

    public function validateFarmacia($validator)
    {
        $detalles = $this->input('detalles');
        $IdsItem = array_column($detalles, 'IdProducto');
        $cuenta = Atencion::where('IdCuentaAtencion', $this->input('IdCuentaAtencion'))->first();
        if (!$cuenta) return;
        $IdTipoFinanciamiento = $cuenta->IdTipoFinanciamiento;
    }

    public function validateTipoFinanciamientoDetalles($validator)
    {
        $detalles = $this->input('detalles');
        $cuenta = Atencion::where('IdCuentaAtencion', $this->input('IdCuentaAtencion'))->first();
        if (!$cuenta) return;
        foreach ($detalles as $key => $item) {
            if ($item['IdTipoFinanciamiento'] == $cuenta->IdTipoFinanciamiento) continue;
            $validator->errors()->add('detalles.' . $key . '.Codigo', 'Financiamiento no coincide con el de la cuenta');
        }
    }

    public function attributes()
    {
        $detalles = $this->get('detalles');
        $i = count($detalles);
        $attr = [
            'caja_id'           => 'Caja',
            'turno_id'          => 'Turno',
            'RUC'               => 'N°Documento',
            'nro_doc_receptor'  => 'N°Documento',
            'IdUsuarioExonera'  => 'Serv.Social',
        ];
        for ($i = 0; $i <= 11; $i++) {
            $attr['detalles.' . $i . '.Total'] = '';
            $attr['detalles.' . $i . '.Total'] = '';
        }
        return $attr;
    }

    public function messages()
    {
        //gt:0
        return [
            'gt' => ':attribute debe ser mayor a 0.',
        ];
    }
}
