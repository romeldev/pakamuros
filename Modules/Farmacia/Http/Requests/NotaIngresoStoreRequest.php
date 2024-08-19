<?php

namespace Modules\Farmacia\Http\Requests;

use App\Models\Facturacion\Proveedor;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\FarmAlmacen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Farmacia\Http\Resources\RelModConceptoResource;
use Modules\Farmacia\Models\MovIngreso;
use Modules\Farmacia\Models\NotaIngreso;
use Modules\Farmacia\Models\RelMod;

class NotaIngresoStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'MovNumero'                 => "nullable",
            'MovTipo'                   => "nullable",
            'FechaCreacion'             => "nullable",
            'Estado'                    => "nullable",
            'IdAlmacenOrigen'           => "required|numeric",
            'IdAlmacenDestino'          => "required|numeric",
            //
            'IdTipoConcepto'            => "required|numeric",
            'DocumentoIdTipo'           => "required|numeric",
            'DocumentoOrigenId'         => "required|numeric",
            'IdTipoCompra'              => "nullable|numeric",
            'Observaciones'             => "nullable|max:100",
            //
            'DocumentoNumero'           => "nullable",
            'DocumentoOrigenNumero'     => "nullable",
            'IdTipoProceso'             => "nullable|numeric",
            'FechaRecepcion'            => "required|date",
            'FechaDocOrigen'            => "nullable",
            'NumeroProceso'             => "nullable",
            //RUC
            'IdProveedor'               => "nullable|numeric",
            'RUC'                       => "nullable",
            'Proveedor'                 => "nullable",
            'Foraneo'                   => "nullable",
            'IdComprobantePago'         => "nullable",
            'Serie'                     => "nullable",
            'Correlativo'               => "nullable",
            'RazonSocial'               => "nullable",
            'IdCuenta'                  => "nullable",
            'CuentaInfo'                => "nullable",
            'HC'                        => "nullable",
            'Paciente'                  => "nullable",
            'Detalles'                  => "nullable",
            // PRODUCTOS
            'TipoPrecioNiN'             => "nullable",
            'EsUnaDonacionOestrategico' => "nullable",
            'Detalles'                  => 'required|array|min:1',
            "Detalles.*.IdProducto"     => "required|numeric",
            "Detalles.*.Cantidad"       => "required|numeric|gt:0",
            "Detalles.*.Precio"         => "required|numeric|gt:0",
            'Detalles.*.Total'          => 'required|numeric|gt:0',
        ];
    }

    public function attributes()
    {
        $attr = [
            'IdAlmacenOrigen' => 'Farm Origen',
            'IdAlmacenDestino' => 'Farm Destino',
            'IdTipoConcepto' => 'Concepto',
            'DocumentoIdTipo' => 'Tipo Documento',
            'DocumentoOrigenId' => 'Documento Origen',
            'IdTipoCompra' => 'Tipo Compra',
            'DocumentoNumero' => 'N° Documento',
            'DocumentoOrigenNumero' => 'N° Documento Origen',
            'IdTipoProceso' => 'Tipo Proceso',
            'FechaRecepcion' => 'Fecha Recepcion',
            'FechaDocOrigen' => 'Fecha Documento Origen',
            'NumeroProceso' => 'N° Proceso',
            'IdCuenta' => 'Cuenta',
            'HC' => 'N° Archivo',
            'RUC' => 'RUC',
        ];

        foreach ($this->Detalles as $key => $detalle) {
            $attr["Detalles.{$key}.IdTipoSalidaBienInsumo"] = 'Tipo Salida';
            $attr["Detalles.{$key}.IdProducto"] = "Producto";
            $attr["Detalles.{$key}.Cantidad"] = 'Cantidad';
            $attr["Detalles.{$key}.Precio"] = 'Precio';
            $attr["Detalles.{$key}.Total"] = 'Total';
        }

        return $attr;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // $this->validateDocumentoNumero($validator);
            $this->validateWithConcept($validator);
        });
    }

    public function validateWithConcept($validator)
    {
        if ($this->IdTipoConcepto == 4) {
            $validator->errors()->add('IdTipoConcepto', 'Distribución solo se puede realizar en nota de salida');
        }
        $almacen = FarmAlmacen::find($this->IdAlmacenDestino);
        if (!$almacen) {
            $validator->errors()->add('IdAlmacenDestino', 'El Almacen no existe');
            return;
        }
        $IdTipoDocNone = 22;
        $concept = RelMod::where('TipoMov', 'E')
            ->where('TipoAlmacen', $almacen->idTipoLocales)
            ->where('TipoSuministro', $almacen->idTipoSuministro)
            ->whereIdTipoConcepto($this->IdTipoConcepto)
            ->with('concepto')
            ->first();
        if (!$concept) {
            $validator->errors()->add('IdTipoConcepto', 'El concepto no existe');
            return;
        }
        $conceptRes = RelModConceptoResource::make($concept)->resolve();
        /**NINGUN DOCUMENTO */
        if ($conceptRes['DocumentoId'] != $IdTipoDocNone) {
            if (!isset($this->DocumentoNumero)) {
                $validator->errors()->add('DocumentoNumero', 'El N° Documento es requerido');
            }
            if (!isset($this->FechaRecepcion)) {
                $validator->errors()->add('FechaRecepcion', 'La Fecha de Recepcion es requerida');
            }
            $this->validateNroDocumento($validator);
        }
        if ($conceptRes['NiDocumentoOrigenId'] != $IdTipoDocNone) {
            if (!isset($this->DocumentoOrigenNumero)) {
                $validator->errors()->add('DocumentoOrigenNumero', 'El N° Documento Origen es requerido');
            }
            if (!isset($this->FechaDocOrigen)) {
                $validator->errors()->add('FechaDocOrigen', 'La Fecha de Documento Origen es requerida');
            }
            $this->validateNroDocumentoOrigen($validator);
        }
        /**ES COMPRA */
        $esCompra = $conceptRes['NiEsCompra'];
        if ($esCompra) {
            $isConcept01 = $conceptRes['ConceptoCodigo'] == '01';
            if ($isConcept01 && !isset($this->NumeroProceso)) {
                $validator->errors()->add('NumeroProceso', 'El N° de Proceso es requerido');
            }
            if ($isConcept01 && !isset($this->IdTipoCompra)) {
                $validator->errors()->add('IdTipoCompra', 'El Tipo de Compra es requerido');
            }
            if ($isConcept01 && !isset($this->IdTipoProceso)) {
                $validator->errors()->add('IdTipoProceso', 'El Tipo de Proceso es requerido');
            }
            $this->validateRUC($validator);
        }
        /**ES DEVOLUCION PACIENTE*/
        $esDevolucionPac = $conceptRes['NiEsDevolucionPaciente'];
        if ($esDevolucionPac) {
            if ($this->Foraneo) {
                if (!isset($this->IdComprobantePago)) {
                    $validator->errors()->add('RazonSocial', 'Ingresar un Comprobante valido');
                }
                $this->validateComprobantePago($validator);
                $docs = array_unique(Arr::pluck($this->Detalles, 'DocumentoNumero'));
                if (count($docs) > 1) {
                    $validator->errors()->add('Detalles', 'Las devoluciones se realizan un comprobante a la vez');
                }
            } else {
                // $docs = array_unique(Arr::pluck($this->Detalles, 'DocumentoNumero'));
                // if (count($docs) > 1) {
                //     $validator->errors()->add('Detalles', 'Las devoluciones se realizan un comprobante a la vez');
                // }
                $this->validateCuenta($validator);
            }
            $this->validateFarmDoc($validator);
            if (!isset($this->FechaRecepcion)) {
                $validator->errors()->add('FechaRecepcion', 'La Fecha de Recepcion es requerida');
            }
        }
    }

    public function validateFarmDoc($validator)
    {
        $IdsAlmacen = array_unique(Arr::pluck($this->Detalles, 'IdAlmacenOrigen'));
        if (count($IdsAlmacen) > 1) {
            $validator->errors()->add('Detalles', 'Las devoluciones se realizan una farmacia a la vez');
        } else if ($IdsAlmacen[0] != $this->IdAlmacenDestino) {
            $validator->errors()->add('Detalles', 'Farmacia debe ser igual a la farmacia destino');
        }
        $docs = array_unique(Arr::pluck($this->Detalles, 'DocumentoNumero'));
        $comprobantes = CajaComprobantePago::whereRaw("CONCAT(NroSerie, '-', NroDocumento) IN ('" . implode("','", $docs) . "')")->get();
        if (count($comprobantes) > 1) {
            $validator->errors()->add('Detalles', 'Los ingresos que tienen comprobante de pago deben de hacer uno a la vez');
        }
        if (count($comprobantes)  > 0 && count($docs) > 1) {
            $validator->errors()->add('Detalles', 'Los ingresos que tienen comprobante de pago deben de hacer uno a la vez');
        }
    }

    public function validateComprobantePago($validator)
    {
        $bill = CajaComprobantePago::find($this->IdComprobantePago);
        if (!$bill) {
            $validator->errors()->add('IdComprobantePago', 'El Comprobante no existe');
            return;
        }
        $billTemp =     CajaComprobantePago::WhereNroDocumento($this->Correlativo)->WhereSerie(strtoupper($this->Serie))->first();
        if ($bill->IdComprobantePago != $billTemp->IdComprobantePago) {
            $validator->errors()->add('RazonSocial', 'La Serie y Correlativo se alteraron despues de seleccionar el comprobante');
        }
        if ($bill->IdEstadoComprobante != 4) {
            $validator->errors()->add('RazonSocial', 'El comprobante fue anulado o devuelto');
        }
    }

    public function validateCuenta($validator)
    {
        if (!isset($this->IdCuenta)) {
            $validator->errors()->add('IdCuenta', 'La Cuenta es requerida');
        }
        if (!isset($this->HC)) {
            $validator->errors()->add('HC', 'El N° de Archivo es requerido');
        }
        $cuenta = Atencion::where('IdCuentaAtencion', $this->IdCuenta)->first();
        if (!$cuenta) {
            $validator->errors()->add('IdCuenta', 'La Cuenta no existe');
        }
        // dd($cuenta->InfoText, $this->CuentaInfo);
        if ($cuenta->InfoText != $this->CuentaInfo && !$this->Foraneo) {
            $validator->errors()->add('CuentaInfo', 'N° Cuenta alterado despues de seleccionar la cuenta');
        }
    }

    public function validateNroDocumento($validator)
    {
        $nroDocumento = $this->DocumentoNumero;
        if (trim($nroDocumento) != '') {
            $mov = MovIngreso::query()
                ->whereNroDocumento($nroDocumento)
                ->where('DocumentoIdtipo', $this->DocumentoIdTipo)
                ->where('idTipoConcepto', $this->IdTipoConcepto)
                ->whereEsActivo()
                ->first();
            if ($mov) {
                if ($mov->tipoDocumento->UniqueInYear) {
                    $date = $mov->fechaCreacion;
                    if ($date->format('Y') == date('Y')) {
                        $validator->errors()->add('DocumentoNumero', 'El N° Documento ya fue registrado en el año actual');
                    }
                } else {
                    $validator->errors()->add('DocumentoNumero', 'El N° Documento ya fue registrado');
                }
            }
        }
    }

    public function validateNroDocumentoOrigen($validator)
    {
        $nroDocumento = (int)$this->DocumentoOrigenNumero;
        $mov = NotaIngreso::query()
            ->with(['movimiento'])
            // ->whereRaw("ISNUMERIC(OrigenNumero) = 1")
            // ->where(DB::raw("CAST(OrigenNumero AS BIGINT)"), $nroDocumento)
            ->where(DB::raw("RTRIM(LTRIM(OrigenNumero))"), trim($nroDocumento))
            ->where('OrigenIdTipo', $this->DocumentoOrigenId)
            ->first();
        if ($mov) {
            //check if is unique in year
            if ($mov->movimiento->tipoDocumento->UniqueInYear) {
                $date = $mov->movimiento->fechaCreacion;
                if ($date->format('Y') == date('Y')) {
                    $validator->errors()->add('DocumentoOrigenNumero', 'El N° Documento ya fue registrado en el año actual');
                }
            } else {
                $validator->errors()->add('DocumentoOrigenNumero', 'El N° Documento ya fue registrado');
            }
        }
    }

    public function validateRUC($validator)
    {
        $ruc = $this->RUC;
        $ruc = preg_replace('/[^0-9]/', '', $ruc);
        if (!isset($this->RUC)) {
            $validator->errors()->add('RUC', 'El RUC es requerido');
        }
        if (strlen($ruc) != 11) {
            $validator->errors()->add('RUC', 'El RUC debe tener 11 digitos');
        }
        $proveedor = Proveedor::where('RUC', $ruc)->first();
        if (empty($proveedor)) {
            $validator->errors()->add('RUC', 'El RUC no se encuentra en la tabla de proveedores');
        }
        if (!empty($proveedor) && $proveedor->idProveedor != $this->IdProveedor) {
            $validator->errors()->add('Proveedor', 'El RUC no coincide con el proveedor seleccionado');
        }
    }
}
