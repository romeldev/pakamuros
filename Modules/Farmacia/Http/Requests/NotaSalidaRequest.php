<?php

namespace Modules\Farmacia\Http\Requests;

use App\SIGH\Models\Common\FarmAlmacen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\MovSalida;

class NotaSalidaRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'MovNumero'                         => 'nullable',
            'MovTipo'                           => 'nullable',
            'FechaCreacion'                     => 'nullable',
            'Estado'                            => 'nullable',
            'IdAlmacenOrigen'                   => 'required',
            'IdAlmacenDestino'                  => 'required',
            'IdTipoConcepto'                    => 'required',
            'DocumentoIdTipo'                   => 'required',
            'Observaciones'                     => 'nullable',
            'DocumentoNumero'                   => 'nullable',
            'IdMotivoAnulacion'                 => 'nullable',
            'TipoPrecioNiNs'                    => 'nullable',
            'DocumentoEsAutomatico'             => 'nullable',
            'Detalles'                          => 'required|array|min:1',
            'Detalles.*.IdTipoSalidaBienInsumo' => 'required',
            'Detalles.*.Cantidad'               => 'required|numeric|gt:0',
            'Detalles.*.Precio'                 => 'required|numeric|gt:0',
            'Detalles.*.Total'                  => 'required|numeric|gt:0',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateNroDocumento($validator);
        });
    }

    public function validateNroDocumento($validator)
    {
        $nroDocumento = $this->DocumentoNumero;
        if (trim($nroDocumento) == '') return;
        $idAlmacenOrigen = $this->IdAlmacenOrigen;
        $almacenOrigen = FarmAlmacen::find($idAlmacenOrigen);
        $mov = MovSalida::query()
            // ->where('MovTipo', 'S')  //pk of RelMod
            ->whereEsActivo()
            ->whereNroDocumento($nroDocumento)
            ->where('idTipoConcepto', $this->IdTipoConcepto) //pk of RelMod
            ->where('DocumentoIdtipo', $this->DocumentoIdTipo) //pk aditional of RelMod
            ->whereHas('origen', function ($q) use ($almacenOrigen) {
                $q->where('idTipoLocales', $almacenOrigen->idTipoLocales)  //pk of RelMod
                    ->where('idTipoSuministro', $almacenOrigen->idTipoSuministro);  //pk of RelMod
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
    // public function validateNroDocumento($validator)
    // {
    //     $nroDocumento = $this->DocumentoNumero;
    //     if (trim($nroDocumento) == '') return;
    //     $idAlmacenOrigen = $this->IdAlmacenOrigen;
    //     $almacenOrigen = FarmAlmacen::find($idAlmacenOrigen);
    //     //filters
    //     $filters['idTipoSuministro'] = $almacenOrigen->idTipoSuministro;
    //     $filters['idTipoLocales'] = $almacenOrigen->idTipoLocales;
    //     $filters['DocumentoIdTipo'] = $this->DocumentoIdTipo;
    //     $filters['IdTipoConcepto'] = $this->IdTipoConcepto;
    //     // dd($filters);
    //     $mov = MovSalida::query()
    //         ->whereHas('TipoConcepto', function ($q) use ($filters) {
    //             $q->whereHas('RelMod', function ($q) use ($filters) {
    //                 $q->where('TipoMov', 'S')
    //                     ->where('TipoSuministro', $filters['idTipoSuministro'])
    //                     ->where('TipoAlmacen', $filters['idTipoLocales'])
    //                     ->where('DocumentoId', $filters['DocumentoIdTipo'])
    //                     ->whereIdTipoConcepto($filters['IdTipoConcepto']);
    //             });
    //         })
    //         ->whereNroDocumento($nroDocumento)
    //         ->first();
    //     if (is_null($mov)) return;
    //     if ($mov->tipoDocumento->UniqueInYear) {
    //         $date = $mov->fechaCreacion;
    //         if ($date->format('Y') == date('Y')) {
    //             $validator->errors()->add('DocumentoNumero', 'El N° Documento ya fue registrado en el año actual');
    //         }
    //     } else {
    //         $validator->errors()->add('DocumentoNumero', 'El N° Documento ya fue registrado');
    //     }
    // }

    public function attributes()
    {
        $attr = [
            'IdAlmacenOrigen'   => 'Almacén Origen',
            'IdAlmacenDestino'  => 'Almacén Destino',
            'IdTipoConcepto'    => 'Tipo Concepto',
            'DocumentoIdTipo'   => 'Tipo Documento',
            'IdMotivoAnulacion' => 'Motivo Anulación',
            'Detalles'          => 'Detalles',
        ];
        foreach ($this->Detalles as $key => $detalle) {
            $attr["Detalles.{$key}.IdProducto"] = "Producto";
            $attr["Detalles.{$key}.IdTipoSalidaBienInsumo"] = 'Tipo Salida';
            $attr["Detalles.{$key}.Cantidad"] = 'Cantidad';
            $attr["Detalles.{$key}.Precio"] = 'Precio';
            $attr["Detalles.{$key}.Total"] = 'Total';
        }
        return $attr;
    }
}
