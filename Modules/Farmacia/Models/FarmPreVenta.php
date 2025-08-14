<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FarmAlmacen;
use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\User;
use Awobaz\Compoships\Compoships;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\FactOrdenBien;

class FarmPreVenta extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmPreVenta";
    public $timestamps      = false;
    protected $primaryKey   = "idPreventa";

    protected $fillable = [
        'idAlmacen',
        'idVendedor',
        'idPaciente',
        'idTipoFinanciamiento',
        'Total',
        'idDiagnostico',
        'idTipoReceta',
        'idCuentaAtencion',
        'idPrescriptor',
        'idUsuario',
        'idUsuarioModifica',
        'idEstadoPreventa',
        'FechaHoraPrescribe',
        'FechaCreacion',
        'FechaModificacion',
        'HoraCreacion',
        'IdFactDocIdent',
        'DocIdentidadExt',
        'PacienteExt',
        'IdReceta',
    ];

    protected $casts = [
        'idPreventa' => 'integer',
        'idAlmacen' => 'integer',
        'idVendedor' => 'integer',
        'idPaciente' => 'integer',
        'idTipoFinanciamiento' => 'integer',
        'Total' => 'float',
        'idDiagnostico' => 'integer',
        'idTipoReceta' => 'integer',
        'idCuentaAtencion' => 'integer',
        'idPrescriptor' => 'integer',
        'idUsuario' => 'integer',
        'idUsuarioModifica' => 'integer',
        'idEstadoPreventa' => 'integer',
        'FechaHoraPrescribe' => 'datetime',
        'FechaCreacion' => 'date',
        'IdReceta' => 'integer',
    ];

    public function detalles()
    {
        return $this->hasMany(FarmPreVentaDetalle::class, 'idPreventa', 'idPreventa');
    }

    public function almacen(): BelongsTo
    {
        return $this->belongsTo(FarmAlmacen::class, 'idAlmacen', 'idAlmacen');
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'idVendedor', 'IdEmpleado');
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'idPaciente', 'IdPaciente');
    }

    public function tipoFinanciamiento(): BelongsTo
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function diagnostico(): BelongsTo
    {
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico');
    }

    public function tipoReceta(): BelongsTo
    {
        return $this->belongsTo(TipoReceta::class, 'idTipoReceta', 'IdTipoReceta');
    }

    public function atencion(): BelongsTo
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function prescriptor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'idPrescriptor', 'IdEmpleado');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'idUsuario', 'IdEmpleado');
    }

    public function usuarioModifica(): BelongsTo
    {
        return $this->belongsTo(User::class, 'idUsuarioModifica', 'IdEmpleado');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoPreventa::class, 'idEstadoPreventa', 'idEstadoPreventa');
    }

    public function movimientoVenta(): HasOne
    {
        return $this->hasOne(Venta::class, 'idPreVenta', 'idPreventa');
    }

    public function factOrdenBien(): HasOne
    {
        return $this->hasOne(FactOrdenBien::class, 'idPreventa', 'idPreventa')->withDefault();
    }

    public function orden(): HasOne
    {
        return $this->hasOne(FactOrdenBien::class, 'idPreventa', 'idPreventa')->withDefault();
    }

    public function comprobantePago()
    {
        return $this->hasOne(CajaComprobantePago::class, 'IdPreventa', 'idPreventa')->withDefault();
    }

    public function receta()
    {
        return $this->hasOneThrough(RecetaFarm::class, Venta::class, 'idPreVenta', 'IdReceta', 'idPreventa', 'idReceta');
    }

    public function recetaFarm()
    {
        return $this->belongsTo(RecetaFarm::class, 'IdReceta', 'idReceta');
    }

    public function datosAdicionales()
    {
        return $this->hasOne(VentaDatosAdicionales::class,'IdPreventa', 'idPreventa')->withDefault();
    }

    public static function storePreVenta($request): FarmPreVenta
    {
        $detalles = $request->Detalles;
        /*graba tabla PreVentas*/
        $preVenta = new FarmPreVenta();
        $preVenta->savePreVenta($request);
        $preVenta->saveDetalles($detalles);

        $orden = $preVenta->saveFactOrdenBien($request);
        $orden->saveDetalles($detalles);

        if ($request->IdReceta > 0) {
            $receta = RecetaFarm::find($request->IdReceta);
            $receta->idEstado = 2; //Atendido
            $receta->save();
            auditSIGH($receta, 'M', null, 'RecetaCabeceraModificar');
            $receta->saveDespacho($detalles, $preVenta->idPreventa);
        }
        return $preVenta;
    }

    public function updatePreVenta($request)
    {
        $detalles = $request->Detalles;
        /*graba tabla PreVentas*/
        $this->savePreVenta($request);
        $this->saveDetalles($detalles);

        $orden = $this->saveFactOrdenBien($request);
        $orden->saveDetalles($detalles);

        if ($request->IdReceta > 0) {
            $receta = RecetaFarm::find($request->IdReceta);
            $receta->idEstado = 2; //Atendido
            $receta->save();
            auditSIGH($receta, 'M', null, 'RecetaCabeceraModificar');
            $receta->saveDespacho($detalles, $this->idPreventa);
        }
        return $this;
    }

    public function savePreVenta($request): FarmPreVenta
    {
        $FechaHoraPrescribe = Carbon::parse($request->FechaHoraPrescribe);
        $this->Total = collect($request->Detalles)->sum('Total');
        $this->idDiagnostico = $request->IdDiagnostico;
        $this->idUsuario = auth()->id();
        $this->idEstadoPreventa = 1;
        $this->FechaHoraPrescribe = $FechaHoraPrescribe->format('Y-m-d H:i:s');
        $this->IdFactDocIdent = $request->IdFactDocIdent;
        $this->DocIdentidadExt = $request->DocIdentidadExt;
        $this->PacienteExt = $request->PacienteExt;
        if (isset($this->idPreventa)) {
            $this->idUsuarioModifica = auth()->id();
            $this->FechaModificacion = Carbon::now()->format('d-m-Y H:i:s');
        } else {
            $this->idAlmacen = $request->IdAlmacen;
            $this->idPaciente = $request->IdPaciente;
            $this->idTipoFinanciamiento = $request->IdTipoFinanciamiento;
            $this->idTipoReceta = $request->IdTipoReceta;
            $this->idCuentaAtencion = $request->IdCuenta;
            $this->idPrescriptor = $request->IdPrescriptor;
            $this->idVendedor = auth()->id();
            $this->FechaCreacion = Carbon::now()->format('Y-m-d');
            $this->HoraCreacion = Carbon::now()->format('H:i');
        }
        $action = isset($this->idPreventa) ? 'M' : 'A';
        $this->IdReceta = $request->IdReceta;

        $this->save();

        if( $this->IdReceta && $this->RecetaFarm->EsRecetaEspecial){
            $this->DatosAdicionales->saveData($request);
        }
        auditSIGH($this, $action);
        return $this;
    }

    public function saveFactOrdenBien($request): FactOrdenBien
    {
        if (isset($this->idComprobantePago)) throw new \Exception("La preventa tiene comprobante emitido en caja", 1);
        $this->factOrdenBien->idPuntoCarga = FactOrdenBien::PTO_CARGA_FARM;
        $this->factOrdenBien->IdPaciente = $this->idPaciente;
        $this->factOrdenBien->idCuentaAtencion = $this->idCuentaAtencion;
        $this->factOrdenBien->idPreventa = $this->idPreventa;
        $this->factOrdenBien->idUsuario = auth()->id();
        $this->factOrdenBien->MovNumero = $request->MovNumero;
        $this->factOrdenBien->ImporteExonerado = $request->ImporteExonerado ?? 0;
        if ($this->factOrdenBien->ImporteExonerado > 0) {
            $this->factOrdenBien->idUsuarioExonera = auth()->id();
        }
        $this->factOrdenBien->idEstadoFacturacion = FactOrdenBien::ESTADO_ATENDIDO;
        $this->factOrdenBien->Descripcion = $request->Descripcion;
        $this->factOrdenBien->Paquete = $request->Paquete;
        $this->factOrdenBien->DNI = $request->DNI;
        if (isset($this->factOrdenBien->idOrden)) {
            //EDIT ACTIONS
        } else {
            $this->factOrdenBien->FechaCreacion = date('Y-m-d');
        }
        $this->factOrdenBien->save();
        return $this->factOrdenBien;
    }

    public function saveDetalles($detalles)
    {
        $many = [];
        foreach ($detalles as $key => $detalle) {
            $many[] = new FarmPreVentaDetalle([
                'idProducto' => $detalle['IdProducto'],
                'Cantidad' => $detalle['Cantidad'],
                'item' => $key + 1,
                'Precio' => $detalle['Precio'],
                'Importe' => $detalle['Total'],
                //ADD
                'Lote' => $detalle['Lote'],
                'FechaVencimiento' => $detalle['FechaVencimiento'],
                'RegistroSanitario' => $detalle['RegistroSanitario'],
            ]);
        }
        $this->detalles()->delete();
        $this->detalles()->saveMany($many);
    }

    public static function anularPreVenta($request)
    {
        $preventa = Self::find($request->IdPreVenta);
        if (!$preventa) throw new \Exception("Preventa no encontrada", 1);
        if ($preventa->idEstadoPreventa == EstadoPreventa::ANULADO) throw new \Exception("Preventa ya anulada", 1);
        if (isset($preventa->factOrdenBien->idComprobantePago)) throw new \Exception("Preventa tiene comprobante emitido en caja", 1);
        $preventa->idEstadoPreventa = EstadoPreventa::ANULADO;
        $preventa->FechaModificacion = Carbon::now()->format('d-m-Y H:i:s');
        $preventa->idUsuarioModifica = auth()->id();
        $preventa->save();
        auditSIGH($preventa, 'E');

        $preventa->factOrdenBien->idEstadoFacturacion = FactOrdenBien::ESTADO_ANULADO;
        $preventa->factOrdenBien->save();


        /**  Receta automatica debb-03/04/2012 */
        $idReceta = $preventa->movimientoVenta->idReceta ?? null;
        if ($idReceta > 0) {
            RecetaFarm::revertirDespachoRecetaYDetalle($idReceta, 0);
        }
    }
}
