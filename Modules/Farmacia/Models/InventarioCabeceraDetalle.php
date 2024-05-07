<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


/*El servio es un alias vinculado a la tabla especialidades */
class InventarioCabeceraDetalle  extends ModelSIGH
{
    protected $table = 'farmInventarioDetalle';

    protected $primaryKey = 'idInventario';

    protected $fillable = [
        'idCabeceraDetalle',
        'idInventario',
        'idProducto',
        'Lote',
        'FechaVencimiento',
        'IdTipoSalidaBienInsumo',
        'Cantidad',
        'Precio',
        'RegistroSanitario',
        'CantidadSaldo',
        'CantidadFaltante',
        'CantidadSobrante',
        'EsHistoricoSaldo',
        // 'Codigo',
        // 'Nombre',

    ];
    protected $casts = [
        'idCabeceraDetalle' =>'integer',
        'idProducto' => 'integer',
        'Lote' => 'string',
        'IdTipoSalidaBienInsumo' => 'integer',
        'Cantidad' => 'integer',
        'Precio' => 'float',




    ];
    public function tipoSalida(){
        return $this->belongsTo(TipoSalidaBienInsumo::class, 'idTipoSalidaBienInsumo', 'IdTipoSalidaBienInsumo')->withDefault();
    }

    public function catalogoBienInsumo()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }

    // public function scopeDisplaySelect($builder)
    // {
    //     return $builder->get()->transform(function ($item) {
    //         return [
    //             'value' => $item->idTipoInventario,
    //             'text'  => $item->Cantidad,
    //         ];
    //     });
    // }

    /*
    public function saveData($request)
    {
        $fechaVencimiento = Carbon::parse($request->FechaVencimiento);
        $date = $this->FechaCreacion->format('Y-m-d');
        $this->idProducto = $request->idProducto;
        $this->Lote = $request->Lote;
    //    $this->FechaVencimiento = $request->FechaVencimiento;
        $this->FechaVencimiento = $fechaVencimiento?? null;
        $this->IdTipoSalidaBienInsumo = $request->IdTipoSalidaBienInsumo;
        $this->Cantidad = $request->Cantidad;
        $this->Precio = $request->Precio;
        $this->RegistroSanitario = $request->RegistroSanitario;
        $this->CantidadSaldo = $request->CantidadSaldo;
        $this->CantidadFaltante = $request->CantidadFaltante;
        $this->CantidadSobrante = $request->CantidadSobrante;
        $this->EsHistoricoSaldo = $request->EsHistoricoSaldo;
        // $this->esPaquete = $request->esPaquete;
        $this->save();

      //  $this->savePrecios($request->Precios);
        // dd('CatalogoBienInsumo', $this->load('Precios')->toArray());
        return $this;
    }
    */

    public function saveData($detallesProductos, $ultimoId)
    {


            foreach ($detallesProductos as $detalleProducto) {
            $nuevoDetalle = new InventarioCabeceraDetalle();

            $nuevoDetalle->idInventario = $ultimoId ?? null;
            $nuevoDetalle->idProducto = $detalleProducto['idProducto'];
            $nuevoDetalle->Lote = $detalleProducto['Lote'];
            $nuevoDetalle->FechaVencimiento = $detalleProducto['FechaVencimiento'] = Carbon::now()->format('Y-m-d H:i:s');
            $nuevoDetalle->IdTipoSalidaBienInsumo = $detalleProducto['idTipoSalidaBienInsumo'];
            $nuevoDetalle->Cantidad = $detalleProducto['Cantidad'];
            $nuevoDetalle->Precio = $detalleProducto['Precio'];
            $nuevoDetalle->RegistroSanitario = $detalleProducto['RegistroSanitario'];
            $nuevoDetalle->CantidadSaldo = 0;
            $nuevoDetalle->CantidadFaltante = 0;
            $nuevoDetalle->CantidadSobrante = 0;
            $nuevoDetalle->EsHistoricoSaldo = 0;

            // Guardar el nuevo detalle
            $nuevoDetalle->save();
        }

        return $this;

    }
    public static function boot()
    {
        parent::boot();

        // Antes de guardar, aplicar validación
        static::saving(function ($detalle) {
            $rules = [
                'FechaVencimiento' => 'required|date|after_or_equal:today',
                // Agrega aquí más reglas de validación si es necesario
            ];

            $validator = Validator::make($detalle->attributesToArray(), $rules);

            if ($validator->fails()) {
                // Si la validación falla, lanza una excepción
                throw new \Exception($validator->errors()->first());
            }
        });
    }


    public function deleteData(){
        return $this->delete();
    }
    // public function saveProducto($data)
    // {
    //     $data = collect($data);

    //     $data = $data->mapWithKeys(function($row){
    //         return [
    //             $row['idIdProducto'] => [
    //                 'Nombre' => $this->Nombre,
    //             ]
    //         ];
    //     })->toArray();

    //     $this->Almacen()->sync($data);
    // }

}
