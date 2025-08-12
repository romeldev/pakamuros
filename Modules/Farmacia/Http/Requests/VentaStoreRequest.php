<?php

namespace Modules\Farmacia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Farmacia\Rules\RecetaFarmDespachoRule;
use Modules\Farmacia\Rules\StockPuedeDispensarRule;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;

class VentaStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $IsVentaD = $this->TipoVenta === 'D';
        $IsPreVenta = $this->TipoVenta === 'P';
        $IsVentaN = $this->TipoVenta === 'N';
        $param247 = $this->Parametros->where('IdParametro', 247)->first()->ValorTexto; //MAX_ITEM_TICKET
        $current = Carbon::now();
        $current->addMinute();
        return [
            // 'MovNumero'               => 'required',
            'DocumentoNumero'         => 'nullable',
            'DocumentoIdTipo'         => 'nullable',
            'EsPreventa'              => 'nullable',
            'Estado'                  => 'nullable',
            'FechaCreacion'           => 'nullable',
            'FuaCodigoPrestacion'     => 'nullable',
            'IdPreVenta'              => 'nullable',
            'IdPaquete'               => 'nullable',
            'IdReceta'                => ['nullable', new RecetaFarmDespachoRule()],
            'MovNumero'               => 'nullable',
            'MovTipo'                 => 'nullable',
            'TipoVenta'               => 'required',
            #P,D,N
            'IdTipoFinanciamiento'    => 'required',
            'IdFuenteFinanciamiento'  => 'nullable',
            'FuenteFinanciamiento'    => 'nullable',
            #D
            'IdPrescriptor'           => $IsVentaD ? 'required' : 'nullable',
            #P
            'IdFactDocIdent'          => $IsPreVenta ? 'required' : 'nullable',
            'DocIdentidadExt'         => $IsPreVenta ? 'required' : 'nullable',
            'PacienteExt'             => $IsPreVenta ? 'required' : 'nullable',
            #P,D,N
            'IdTipoReceta'            => 'required',
            'IdDiagnostico'           => 'nullable',
            #D
            'IdCuenta'                => $IsVentaD ? 'required' : 'nullable',
            #D,N(TFINAN 6,10)
            'IdPaciente'              => $IsVentaD || ($IsVentaN && in_array($this->IdTipoFinanciamiento, [6, 10])) ? 'required' : 'nullable',
            'IdServicioPaciente'      => $IsVentaD ? 'required' : 'nullable',
            'AtencionText'            => $IsVentaD ? 'required' : 'nullable',
            // 'EstadoCuentaColor'       => $IsVentaD ? 'required' : 'nullable',
            'NroHistoriaClinica'      => $IsVentaD ? 'required' : 'nullable',
            'Paciente'                => $IsVentaD ? 'required' : 'nullable',
            'FechaHoraPrescribe'      => 'required|date|before_or_equal:' . $current->format('Y-m-d H:i'),
            'IAFANoCubre'             => 'required',
            'Despachado'              => 'required',
            #P,D,N
            'IdAlmacen'               => 'required',
            'Detalles'                => 'required|array|min:1|max:' . $param247,
            'Detalles.*.IdProducto'   => 'required',
            'Detalles.*.Cantidad'       => 'required|numeric|gt:0',
            'Detalles.*.Precio'         => 'required|numeric|gt:0',
            'Detalles.*.Total'          => 'required|numeric|gt:0',

            // receta especial
            'Recibe.IdTipoDocumento'  => 'required_if:IdTipoRecetaAtencion,5',
            'Recibe.NroDocumento'     => 'required_if:IdTipoRecetaAtencion,5',
            'Recibe.ApellidosNombre'  => 'required_if:IdTipoRecetaAtencion,5',
            'Recibe.Direccion'        => 'required_if:IdTipoRecetaAtencion,5',

        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->FechaHoraPrescribe && $this->IdCuenta) {
                $cuenta = Atencion::where('IdCuentaAtencion', $this->IdCuenta)->first();
                if ($this->FechaHoraPrescribe < $cuenta->FechaIngreso) {
                    $validator->errors()->add('FechaHoraPrescribe', 'No puede ser menor a la fecha de ingreso de la cuenta');
                }
            }
            // $this->validateDetallesUnique($validator);
            $this->validateDetallesUniqueLote($validator);
            $this->validateDetallesCantidad($validator);
            $this->validateFinanciamientoPermitido($validator);
        });
    }

    public function validateDetallesUniqueLote($validator)
    {
        $detalles = collect($this->Detalles);
        foreach ($detalles as $key => $detalle) {
            $items = $detalles->where('IdProducto', $detalle['IdProducto'])
                ->when(isset($detalle['Lote']), function ($query) use ($detalle) {
                    return $query->where('Lote', $detalle['Lote']);
                })
                ->when(isset($detalle['FechaVencimiento']), function ($query) use ($detalle) {
                    return $query->where('FechaVencimiento', $detalle['FechaVencimiento']);
                })
                ->when(isset($detalle['RegistroSanitario']), function ($query) use ($detalle) {
                    return $query->where('RegistroSanitario', $detalle['RegistroSanitario']);
                });
            if ($items->count() > 1) {
                $validator->errors()->add("Detalles.{$key}.IdProducto", 'El producto lote solo se puede registrar una vez');
            }
        }
    }

    public function validateDetallesUnique($validator)
    {
        $detalles = collect($this->Detalles);
        foreach ($detalles as $key => $detalle) {
            $items = $detalles->where('IdProducto', $detalle['IdProducto']);
            if ($items->count() > 1) {
                $validator->errors()->add("Detalles.{$key}.IdProducto", 'El producto solo se puede registrar una vez');
            }
        }
    }

    public function validateDetallesCantidad($validator)
    {
        $param220 = $this->Parametros->where('IdParametro', 220)->first()->ValorTexto; //FDIASVTAs
        foreach ($this->Detalles as $key => $detalle) {
            $saldos = $detalle['DBSaldos']->where('idProducto', $detalle['IdProducto']);
            $rule = new StockPuedeDispensarRule($detalle['IdProducto'], $this->IdAlmacen, $saldos, $param220);
            $rule->passes("Detalles.{$key}.Cantidad", $detalle['Cantidad']);
            if ($rule->message()) {
                $validator->errors()->add("Detalles.{$key}.Cantidad", $rule->message());
            }
        }
    }

    public function validateFinanciamientoPermitido($validator)
    {
        $tipoFinanciamiento = TipoFinanciamiento::find($this->IdTipoFinanciamiento);
        $ids = array_unique(array_column($this->Detalles, 'IdTipoSalidaBienInsumo'));
        //16: estrategia
        if (in_array($tipoFinanciamiento->idTipoConcepto, [16]) || in_array(2, $ids)) {
            $validator->errors()->add('IdTipoFinanciamiento', 'El tipo de financiamiento no permitido en venta');
        }
    }

    // public function validateTipoSalidaDetalles($validator)
    // {
    //     dd($this->Detalles);
    //     $ids = array_unique(array_column($this->Detalles, 'IdTipoSalidaBienInsumo'));
    //     $salidas = TipoSalidaBienInsumo::whereIn('IdTipoSalidaBienInsumo', $ids)->get();
    //     //2 intervencion sanitaria
    //     //4 donacion
    //     foreach ($this->Detalles as $key => $row) {
    //         $tipoSalida = $salidas->where('IdTipoSalidaBienInsumo', $row['IdTipoSalidaBienInsumo'])->first();
    //         if (in_array($tipoSalida->IdTipoSalidaBienInsumo, [2, 4])) {
    //             $validator->errors()->add("Detalles.{$key}.IdProducto", "$tipoSalida->tipo no permitido en venta");
    //         }
    //     }
    // }

    public function attributes()
    {
        $attr = [
            "IdPaciente" => "paciente",
            "IdTipoFinanciamiento" => "Tipo Financiamiento",
            "IdAlmacen" => "Almacen",
            "IdProducto" => "Producto",
            "IdCuenta" => "Cuenta",
            "IdTipoReceta" => "Tipo Receta",
        ];
        foreach ($this->Detalles as $key => $detalle) {
            $attr["Detalles.{$key}.Cantidad"] = "Cantidad";
            $attr["Detalles.{$key}.IdProducto"] = "Producto";
            $attr["Detalles.{$key}.Precio"] = "Precio";
            $attr["Detalles.{$key}.Total"] = "Total";
        }
        return $attr;
    }

    public function messages()
    {
        return [
            'FuaCodigoPrestacion.required' => 'No tiene FuaCodigoPrestacion',
            'FechaHoraPrescribe.before_or_equal' => 'La fecha de prescripción no puede ser mayor a la fecha actual',
            'IdServicioPaciente.required' => 'Servicio de paciente es requerido',
            'Recibe.IdTipoDocumento.required_if' => 'Tipo documento es obligatorio',
            'Recibe.NroDocumento.required_if' => 'Número de documento es obligatorio',
            'Recibe.ApellidosNombre.required_if' => 'Apellidos y nombre es obligatorio',
            'Recibe.Direccion.required_if' => 'Dirección es obligatorio',
        ];
    }
}
