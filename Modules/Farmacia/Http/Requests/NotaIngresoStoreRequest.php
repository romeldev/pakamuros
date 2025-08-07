<?php

namespace Modules\Farmacia\Http\Requests;

use App\Models\Facturacion\Proveedor;
use App\Models\Farmacia\FarmTipoConcepto;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\FarmAlmacen;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Farmacia\Http\Resources\RelModConceptoResource;
use Modules\Farmacia\Models\MovIngreso;
use Modules\Farmacia\Models\RegistroSanitario;
use Modules\Farmacia\Models\RelMod;
use Modules\Farmacia\Models\TipoDocumento;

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
            'Observaciones'             => "nullable",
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
        $canDistriInv = \Modules\Common\Models\Parametro::findKey('FARMACIA.NIF_DISTRI_INVEN');
        if ($this->IdTipoConcepto == 4 && $canDistriInv == '0') {
            $validator->errors()->add('IdTipoConcepto', 'Distribución solo se puede realizar en nota de salida');
        }
        //DEVOLUCION X VENCIMIENTO
        if ($this->IdTipoConcepto != 5) {
            $detalles = $this->Detalles;
            foreach ($detalles as $key => $row) {
                if (isset($row['FechaVencimiento']) && Carbon::parse($row['FechaVencimiento'])->isPast()) {
                    $validator->errors()->add("Detalles.$key.FechaVencimiento", 'La Fecha de Vencimiento no puede ser menor a la fecha actual');
                }
            }
        }
        $almacen = FarmAlmacen::find($this->IdAlmacenDestino);
        if (!$almacen) {
            $validator->errors()->add('IdAlmacenDestino', 'El Almacen no existe');
            return;
        }
        $IdTipoDocNone = 22;
        $relMod = RelMod::where('TipoMov', 'E')
            ->where('TipoAlmacen', $almacen->idTipoLocales)
            ->where('TipoSuministro', $almacen->idTipoSuministro)
            ->whereIdTipoConcepto($this->IdTipoConcepto)
            ->with('concepto')
            ->first();
        if (!$relMod) {
            $validator->errors()->add('IdTipoConcepto', 'El concepto no existe');
            return;
        }
        $conceptRes = RelModConceptoResource::make($relMod)->resolve();
        $isConceptCompra = $conceptRes['ConceptoCodigo'] == '01';
        $ordenCompraWithPPA = $conceptRes['NiDocumentoOrigenCodigo'] == '13' && $conceptRes['DocumentoCodigo'] == '14';
        /**NINGUN DOCUMENTO */
        if ($conceptRes['DocumentoId'] != $IdTipoDocNone) {
            if (!isset($this->DocumentoNumero)) {
                $validator->errors()->add('DocumentoNumero', 'El N° Documento es requerido');
            }
            if (!isset($this->FechaRecepcion)) {
                $validator->errors()->add('FechaRecepcion', 'La Fecha de Recepcion es requerida');
            }
            // NO ES ORDEN DE COMPRA CON PPA
            if (!$ordenCompraWithPPA) {
                $this->validateNroDocumento($validator);
            } else {
                $this->validateOrdenCompraWithPPA($validator);
            }
        }
        if ($conceptRes['NiDocumentoOrigenId'] != $IdTipoDocNone) {
            if (!isset($this->DocumentoOrigenNumero)) {
                $validator->errors()->add('DocumentoOrigenNumero', 'El N° Documento Origen es requerido');
            }
            if (!isset($this->FechaDocOrigen)) {
                $validator->errors()->add('FechaDocOrigen', 'La Fecha de Documento Origen es requerida');
            }
            if (!$ordenCompraWithPPA) {
                $this->validateNroDocumentoOrigen($validator);
            }
        }

        /**ES COMPRA */
        $esCompra = $conceptRes['NiEsCompra'];
        if ($esCompra) {
            if ($isConceptCompra && !isset($this->NumeroProceso)) {
                $validator->errors()->add('NumeroProceso', 'El N° de Proceso es requerido');
            }
            if ($isConceptCompra && !isset($this->IdTipoCompra)) {
                $validator->errors()->add('IdTipoCompra', 'El Tipo de Compra es requerido');
            }
            if ($isConceptCompra && !isset($this->IdTipoProceso)) {
                $validator->errors()->add('IdTipoProceso', 'El Tipo de Proceso es requerido');
            }
            $this->validateRUC($validator);
            //VALIDATE REGISTRO SANITARIO
            $this->validateRegistroSanitario($validator);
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
        } else if ($cuenta->InfoText != $this->CuentaInfo && !$this->Foraneo) {
            $validator->errors()->add('CuentaInfo', 'N° Cuenta alterado despues de seleccionar la cuenta');
        }
    }

    public function validateNroDocumento($validator)
    {
        $nroDocumento = $this->DocumentoNumero;
        if (trim($nroDocumento) == '') return;
        $almacen = FarmAlmacen::find($this->IdAlmacenDestino);
        $mov = MovIngreso::query()
            ->whereEsActivo()
            ->whereNroDocumento($nroDocumento)
            ->where('idTipoConcepto', $this->IdTipoConcepto) //pk of RelMod
            ->where('DocumentoIdtipo', $this->DocumentoIdTipo) //pk aditional of RelMod
            ->whereHas('destino', function ($q) use ($almacen) {
                $q->where('idTipoLocales', $almacen->idTipoLocales)  //pk of RelMod
                    ->where('idTipoSuministro', $almacen->idTipoSuministro);  //pk of RelMod
            })
            ->orderBy('fechaCreacion', 'desc')
            ->first();
        if (is_null($mov)) return;
        if ($mov->tipoDocumento->UniqueInYear) {
            $date = $mov->fechaCreacion;
            if ($date->format('Y') == date('Y')) {
                $validator->errors()->add('DocumentoNumero', 'El N° Documento ya fue registrado en el año actual');
            }
        } else {
            $validator->errors()->add('DocumentoNumero', 'El N° Documento ya fue registrado');
        }
    }

    public function validateNroDocumentoOrigen($validator)
    {
        $concepto = FarmTipoConcepto::find($this->IdTipoConcepto);
        $docOri = TipoDocumento::find($this->DocumentoOrigenId);
        if (!$concepto || !$docOri) return;
        $esTransferenciaUE = $concepto->codigoMINSA == '09';
        $codPuedenRepetir = ['03', '09', '13', '20']; //GR, FACT, OC, PC
        if ($esTransferenciaUE && in_array($docOri->CodigoMINSA, $codPuedenRepetir)) return;
        $nroDocumento = (int)$this->DocumentoOrigenNumero;
        $mov = MovIngreso::query()
            ->whereHas('notaIngreso', function ($q) use ($nroDocumento) {
                $q->whereNroDocumento($nroDocumento)
                    ->where('OrigenIdTipo', $this->DocumentoOrigenId);
            })
            ->whereEsActivo()
            ->orderBy('fechaCreacion', 'desc')
            ->first();
        if (is_null($mov)) return;
        //check if is unique in year
        if ($mov->tipoDocumento->UniqueInYear) {
            $date = $mov->fechaCreacion;
            if ($date->format('Y') == date('Y')) {
                $validator->errors()->add('DocumentoOrigenNumero', 'El N° Documento ya fue registrado en el año actual');
            }
        } else {
            $validator->errors()->add('DocumentoOrigenNumero', 'El N° Documento ya fue registrado');
        }
    }

    public function validateOrdenCompraWithPPA($validator)
    {
        $docOC = $this->DocumentoOrigenNumero;
        $docPPA = $this->DocumentoNumero;
        $mov = MovIngreso::query()
            ->whereHas('notaIngreso', function ($q) use ($docOC) {
                $q->whereNroDocumento($docOC)
                    ->where('OrigenIdTipo', $this->DocumentoOrigenId);
            })
            ->whereNroDocumento($docPPA)
            ->where('DocumentoIdtipo', $this->DocumentoIdTipo)
            ->whereEsActivo()
            ->whereYear('fechaCreacion', date('Y'))
            ->orderBy('fechaCreacion', 'desc')
            ->first();
        if (is_null($mov)) return;
        $validator->errors()->add('DocumentoNumero', 'PPA ya fue registrado en la Orden de Compra');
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

    public function validateRegistroSanitario($validator)
    {
        $detalles = $this->Detalles;
        $nifValidar = \Modules\Common\Models\Parametro::findKey('FARMACIA.NI_VALIDAR_REG_SANITARIO');
        if ($nifValidar == 0) return;
        foreach ($detalles as $key => $detalle) {
            if (isset($detalle['RegistroSanitario']) && $detalle['RegistroSanitario'] != RegistroSanitario::SIN_REGISTRO) {
                $regSan = RegistroSanitario::firstWhere('RegistroSanitario', $detalle['RegistroSanitario']);
                if (empty($regSan)) {
                    $validator->errors()->add("Detalles.$key.RegistroSanitario", "R.S. no valido, pude usar 'SINREG'");
                } else if ($regSan->Vencido) {
                    $validator->errors()->add("Detalles.$key.RegistroSanitario", "R.S. vencio {$regSan->FechaVencimiento->format('d-m-Y')}");
                }
            }
        }
    }
}
