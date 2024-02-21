<?php

namespace Modules\Caja\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Foundation\Http\FormRequest;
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
        $ruleDocRecep = "required";
        $isFarm = $this->idFarmacia === 'FARMACIA';
        $tipoComprobante = $this->get('IdTipoComprobante');
        $facDocs = FactIdenDoc::get();
        $callValDoc = function ($docId) use ($facDocs) {
            $ruleDocRecep = "required";
            $facDoc = $facDocs->where('id', $docId)->first();
            if ($facDoc->type != 'text') {
                $ruleDocRecep .= "|numeric";
            }
            if ($facDoc->exact_length) {
                $ruleDocRecep .= "|digits:" . $facDoc->length;
            } else {
                $ruleDocRecep .= "|max:" . $facDoc->length;
            }
            return $ruleDocRecep;
        };

        if ($tipoComprobante == 2) {
            $ruleDocRecep .= "|numeric|digits:11";
        } else {
            $ruleDocRecep = $callValDoc($this->get('fact_doc_id_receptor'));
        }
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
            "Total"                     => "required|gt:0",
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
            "nro_doc_receptor"          => $ruleDocRecep,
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
            $IdReceta = $this->input('IdReceta');
            // dd($IdReceta);
            if (isset($IdReceta)) {
                $receta = Receta::find($IdReceta);
                if (!$receta) {
                    $validator->errors()->add('IdReceta', 'La receta no existe en el sistema');
                }
                if ($receta->idEstado != 1) {
                    $validator->errors()->add('IdReceta', 'La receta tiene estado distinto a registrado');
                }
                if ($receta->IdPuntoCarga != 5) {
                    $this->validateServicios($validator);
                } else {
                }
            }
        });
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
            }
            if (!$item->Precios->count()) {
                $validator->errors()->add('detalles. ' . $key . '.PrecioUnitario', 'El item no tiene precio registrado en el sistema');
            }
            if ($detalle['Precio'] - $item->Precios->first()->PrecioUnitario != 0) {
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
