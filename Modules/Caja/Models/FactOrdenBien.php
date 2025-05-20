<?php

namespace Modules\Caja\Models;

use App\Models\Atencion;
use App\Models\Farmacia\FactCatalogoPaquete;
use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Farmacia\Models\FarmPreVenta;

class FactOrdenBien extends ModelSIGH
{
    use Compoships;
    protected $table        = "FactOrdenesBienes";
    protected $primaryKey   = "idOrden";
    public $timestamps      = false;
    const PTO_CARGA_FARM    = 5;
    const ESTADO_ATENDIDO  = 1;
    const ESTADO_PENDIENTE = 3;
    const ESTADO_ANULADO   = 9;

    protected $fillable = [
        'idPuntoCarga',
        'IdPaciente',
        'idCuentaAtencion',
        'idComprobantePago',
        'MovNumero',
        'MovTipo',
        'idPreventa',
        'ImporteExonerado',
        'FechaCreacion',
        'idUsuario',
        'idEstadoFacturacion',
        'idUsuarioExonera',
        'Descripcion',
        'Paquete',
        'DNI',
    ];


    protected $casts = [
        'FechaCreacion' => 'date',
        'idComprobantePago' => 'integer',
        'idCuentaAtencion' => 'integer',
        'idEstadoFacturacion' => 'integer',
        'idOrden' => 'integer',
        'IdPaciente' => 'integer',
        'idPreventa' => 'integer',
        'idPuntoCarga' => 'integer',
        'idUsuario' => 'integer',
        'idUsuarioExonera' => 'integer',
        'ImporteExonerado' => 'float',
    ];

    public function scopePendientePago($query)
    {
        return $query->where('idEstadoFacturacion', 1)->whereNotNull('idPreventa');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'idPuntoCarga', 'IdPuntoCarga');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function estadoFacturacion()
    {
        return $this->belongsTo(EstadoFacturacion::class, 'idEstadoFacturacion', 'IdEstadoFacturacion');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(FactBienPago::class, 'IdOrden', 'idOrden');
    }

    public function comprobantePago()
    {
        return $this->belongsTo(CajaComprobantePago::class, 'idComprobantePago', 'IdComprobantePago')->withDefault();
    }

    public function preventa(){
        return $this->belongsTo(FarmPreVenta::class, 'idPreventa', 'idPreventa');
    }

    public function saveDetalles($detalles)
    {
        $many = [];
        foreach ($detalles as $detalle) {
            $many[] = new FactBienPago([
                'IdProducto' => $detalle['IdProducto'],
                'CantidadPagar' => $detalle['Cantidad'],
                'PrecioVenta' => $detalle['Precio'],
                'TotalPagar' => $detalle['Total'],
                //ADD
                'Lote' => $detalle['Lote'],
                'FechaVencimiento' => $detalle['FechaVencimiento'],
                'RegistroSanitario' => $detalle['RegistroSanitario'],
            ]);
        }
        $this->detalles()->delete();
        $this->detalles()->saveMany($many);
    }

    public function saveOrden($request)
    {
        $this->idCuentaAtencion = $request->IdCuenta;
        $this->idEstadoFacturacion = $request->IdEstadoFacturacion;
        $this->IdPaciente = $request->IdPaciente;
        $this->idPreventa = $request->IdPreventa;
        $this->idPuntoCarga = $request->IdPuntoCarga;
        $this->idComprobantePago = $request->IdComprobantePago;
        $this->ImporteExonerado = $request->ImporteExonerado ?? 0;
        $this->idUsuarioExonera = $request->idUsuarioExonera ?? 0;
        $this->Descripcion = $request->Descripcion;
        if (!$this->Paquete && isset($request->IdPaquete)) {
            $paquete = FactCatalogoPaquete::find($request->IdPaquete);
            $this->Paquete = $paquete->Codigo . ' ' . $paquete->Descripcion;
        }else{
            $this->Paquete = $request->Paquete;
        }
        $this->DNI = $request->DNI;
        if ($this->idOrden) {
            //EDIT ACTIONS

        } else {
            $this->idUsuario = auth()->id();
            $this->FechaCreacion = date('Y-m-d');
            $this->MovNumero = $request->MovNumero;
            $this->MovTipo = $request->MovTipo;
        }
        $this->save();
        return $this;
    }

    // public function saveOrden($request){
    //     $this->idPuntoCarga = Self::PTO_CARGA_FARM;
    //     $this->IdPaciente = $request->IdPaciente;
    //     $this->idCuentaAtencion = $request->IdCuenta;
    //     $this->idComprobantePago = $request->idComprobantePago;
    //     $this->idPreventa = $request->idPreventa;
    //     $this->idUsuario = auth()->id();
    //     $this->MovNumero = $request->MovNumero;
    //     if (isset($request->ImporteExonerado)) {
    //         $this->ImporteExonerado = $request->ImporteExonerado;
    //         $this->idUsuarioExonera = $request->idUsuarioExonera;
    //     }
    //     $this->idEstadoFacturacion = $request->idEstadoFacturacion;
    //     $this->Descripcion = $request->Descripcion;
    //     $this->Paquete = $request->Paquete;
    //     $this->DNI = $request->DNI;
    //     if ($request->idOrden) {
    //         //EDIT ACTIONS

    //     }else{
    //         $this->FechaCreacion = date('Y-m-d');
    //     }
    //     $this->save();
    //     return $this;
    // }
}
