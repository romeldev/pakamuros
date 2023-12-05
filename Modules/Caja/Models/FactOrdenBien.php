<?php

namespace Modules\Caja\Models;

use App\Models\Atencion;
use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FactOrdenBien extends ModelSIGH
{
    protected $table        = "FactOrdenesBienes";
    protected $primaryKey   = "idOrden";
    public $timestamps      = false;
    CONST PTO_CARGA_FARM    = 5;
    CONST ESTADO_ATENDIDO  = 1;
    CONST ESTADO_PENDIENTE = 3;

    protected $fillable = [
        'idPuntoCarga',
        'IdPaciente',
        'idCuentaAtencion',
        'idComprobantePago',
        'MovNumero',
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

    public function detalles() : HasMany
    {
        return $this->hasMany(FactBienPago::class, 'IdOrden', 'idOrden');
    }

    public function saveDetalles($detalles){
        $many = [];
        foreach ($detalles as $detalle) {
            $many[] = new FactBienPago([
                'IdProducto' => $detalle['IdProducto'],
                'CantidadPagar' => $detalle['Cantidad'],
                'PrecioVenta' => $detalle['Precio'],
                'TotalPagar' => $detalle['Total'],
            ]);
        }
        $this->detalles()->saveMany($many);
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
