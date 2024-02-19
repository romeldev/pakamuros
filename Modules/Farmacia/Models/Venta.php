<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Awobaz\Compoships\Compoships;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Awobaz\Compoships\Database\Eloquent\Relations\HasMany;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Farmacia\Models\FarmPreVenta;
// use App\Traits\HasCompositePrimaryKey;
use Carbon\Carbon;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;

class Venta extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoVentas";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "movNumero";

    protected $fillable = [
        "movNumero",
        "movTipo",
        "tipoVenta",
        "idPreVenta",
        "idTipoFinanciamiento",
        "idPrescriptor",
        "idTipoReceta",
        "idDiagnostico",
        "idCuentaAtencion",
        "IdServicioPaciente",
        "idFuenteFinanciamiento",
        "idPaciente",
        "FechaHoraPrescribe",
        "IdPaquete",
        "idReceta",
    ];

    protected $casts = [
        "movNumero"                 => "integer",
        "movTipo"                   => "string",
        "idPreVenta"                => "integer",
        "idTipoFinanciamiento"      => "integer",
        "idPrescriptor"             => "integer",
        "idTipoReceta"              => "integer",
        "idDiagnostico"             => "integer",
        "idCuentaAtencion"          => "integer",
        "IdServicioPaciente"        => "integer",
        "idFuenteFinanciamiento"    => "integer",
        "idPaciente"                => "integer",
        "FechaHoraPrescribe"        => "datetime",
        "IdPaquete"                 => "integer",
        "idReceta"                  => "integer",
    ];

    protected static function booted()
    {
        static::addGlobalScope('MovVenta', function ($query) {
            $query->where('movTipo', 'S');
        });
    }

    public function preventa()
    {
        return $this->belongsTo(FarmPreVenta::class, 'idPreVenta', 'idPreventa');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idPaciente', 'IdPaciente');
    }

    public function movimiento(): BelongsTo
    {
        return $this->belongsTo(FarmMovimiento::class, ['movNumero', 'movTipo'], ['MovNumero', 'MovTipo']);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(FarmMovimientoVentaDetalle::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function FactBienesFinanciamientos(): HasMany
    {
        return $this->hasMany(FacturacionBienFinanciamiento::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }

    public function atencion(): BelongsTo
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function receta(): BelongsTo
    {
        return $this->belongsTo(RecetaFarm::class, 'idReceta', 'IdReceta');
    }

    public function ordenBien(){
        return $this->belongsTo(FactOrdenBien::class, ['movNumero', 'movTipo'], ['MovNumero', 'MovTipo'])->withDefault();
    }

    public function diagnostico(){
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico');
    }

    public function saveMovimiento($request): self
    {
        $this->tipoVenta = $request->TipoVenta;
        $this->idPreVenta = $request->IdPreVenta;
        $this->idTipoFinanciamiento = $request->IdTipoFinanciamiento;
        $this->idPrescriptor = $request->IdPrescriptor;
        $this->idTipoReceta = $request->IdTipoReceta;
        $this->idDiagnostico = $request->IdDiagnostico;
        $this->idCuentaAtencion = $request->IdCuenta;
        $this->IdServicioPaciente = $request->IdServicioPaciente ?? 0;
        $this->idFuenteFinanciamiento = $request->IdFuenteFinanciamiento;
        $this->idPaciente = $request->IdPaciente;
        $this->FechaHoraPrescribe = $request->FechaHoraPrescribe;
        $this->IdPaquete = $request->IdPaquete;
        $this->idReceta = $request->IdReceta;

        if (isset($this->movNumero) && isset($this->movTipo)) {
            //EDIT ACTIONS

        } else {
            $this->movNumero = $request->MovNumero;
            $this->movTipo = $request->MovTipo;
        }
        $this->save();
        return $this;
    }

    public function storeDetalles($detalles)
    {
        $many = [];
        foreach ($detalles as $detalle) {
            $many[] = new FarmMovimientoVentaDetalle([
                'MovNumero' => $this->movNumero,
                'MovTipo' => $this->movTipo,
                'idProducto' => $detalle['IdProducto'],
                'cantidad' => $detalle['Cantidad'],
                'precio' => $detalle['Precio'],
                'total' => $detalle['Total'],
            ]);
        }
        $this->detalles()->saveMany($many);
    }

    public function storeFactBienesFinanciamientos($detalles)
    {
        $many = [];
        $fechaCreacion = Carbon::now();
        foreach ($detalles as $detalle) {
            $codigo = $detalle['Codigo'];
            $idTipoFinanciamiento = $this->idTipoFinanciamiento;
            $producto = CatalogoBienInsumoHosp::WhereCodigoYTipoFinanciamiento($codigo, $idTipoFinanciamiento)->first();
            if (!$producto) {
                throw new \Exception("No se encontró el producto {$codigo} para el tipo de financiamiento {$idTipoFinanciamiento}", 1);
            }
            $many[] = new FacturacionBienFinanciamiento([
                'MovNumero' => $this->movNumero,
                'MovTipo' => $this->movTipo,
                'IdProducto' => $detalle['IdProducto'],
                'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
                'idFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
                'CantidadFinanciada' => $detalle['Cantidad'],
                'PrecioFinanciado' => $detalle['Precio'],
                'TotalFinanciado' => round(($detalle['Cantidad'] * $producto->PrecioUnitario), 2),
                'FechaAutoriza' => $fechaCreacion,
                'IdUsuarioAutoriza' => auth()->id(),

            ]);
        }
        $this->FactBienesFinanciamientos()->saveMany($many);
    }
}
