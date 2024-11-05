<?php

namespace Modules\Farmacia\Models;

use App\Models\Facturacion\Proveedor;
use App\Models\ModelSIGH;
use App\SIGH\Models\Caja\ComprobantePago;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use App\User;
use Carbon\Carbon;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;
use Modules\SISPRO\Models\Paquete;

class MovDetalleWithCab extends ModelSIGH
{
    protected $table        = "FarmMovDetalladoWithCabView";
    public $incrementing    = false;
    protected $primaryKey   = null;
    protected $dates        = ["FechaVencimiento", "FechaAnulacion", "FechaCreacion", "FechaHoraPrescribe", "DocumentoFechaRecepcionNI", "OrigenFechaNI", "FechaModificacionNI"];

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'IdAlmacenOrigen',
        'IdAlmacenDestino',
        'IdTipoConcepto',
        'DocumentoIdtipo',
        'DocumentoNumeroCab',
        'Observaciones',
        'TotalCab',
        'IdMotivoAnulacion',
        'FechaAnulacion',
        'IdUsuarioAnulacion',
        'FechaCreacion',
        'IdUsuario',
        'IdEstadoMovimiento',
        'IdMedicoPrescriptor',
        'IdDiagnostico',
        'IdPaciente',
        'FechaHoraPrescribe',
        'IdCuentaAtencion',
        'IdFuenteFinanciamiento',
        'TipoVenta',
        'IdPreVenta',
        'IdTipoFinanciamientoV',
        'IdTipoRecetaV',
        'IdServicioPacienteV',
        'IdPaqueteV',
        'IdRecetaV',
        'DocumentoFechaRecepcionNI',
        'OrigenIdTipoNI',
        'OrigenNumeroNI',
        'OrigenFechaNI',
        'IdProveedorNI',
        'IdTipoCompraNI',
        'IdTipoProcesoNI',
        'NumeroProcesoNI',
        'IdComprobantePagoNI',
        'FechaModificacionNI',
        'IdUsuarioModificaNI',
        'IdCoordinadorP',
        'IdComponenteP',
        'IdSubComponenteP',
        'IdServicioIngreso',
        'IdMedicoIngreso',
        'IdEspecialidadMedico',
        'IdMedicoEgreso',
        'IdProducto',
        'Lote',
        'FechaVencimiento',
        'IdTipoSalidaBienInsumo',
        'Item',
        'Cantidad',
        'Precio',
        'Total',
        'RegistroSanitario',
        'DocumentoNumero',
        'Codigo',
        'Insumo',
    ];

    protected $casts = [
        "MovNumero" => "integer",
        "IdAlmacenOrigen" => "integer",
        "IdAlmacenDestino" => "integer",
        "IdTipoConcepto" => "integer",
        "DocumentoIdtipo" => "integer",
        "TotalCab" => "float",
        "IdMotivoAnulacion" => "integer",
        "IdUsuarioAnulacion" => "integer",
        "IdUsuario" => "integer",
        "IdEstadoMovimiento" => "integer",
        "IdMedicoPrescriptor" => "integer",
        "IdDiagnostico" => "integer",
        "IdPaciente" => "integer",
        "IdCuentaAtencion" => "integer",
        "IdFuenteFinanciamiento" => "integer",
        "IdPreVenta" => "integer",
        "IdTipoFinanciamientoV" => "integer",
        "IdTipoRecetaV" => "integer",
        "IdServicioPacienteV" => "integer",
        "IdPaqueteV" => "integer",
        "IdRecetaV" => "integer",
        "OrigenIdTipoNI" => "integer",
        "IdProveedorNI" => "integer",
        "IdTipoCompraNI" => "integer",
        "IdTipoProcesoNI" => "integer",
        "IdComprobantePagoNI" => "integer",
        "IdUsuarioModificaNI" => "integer",
        "IdCoordinadorP" => "integer",
        "IdComponenteP" => "integer",
        "IdSubComponenteP" => "integer",
        "IdProducto" => "integer",
        "IdTipoSalidaBienInsumo" => "integer",
        "Item" => "integer",
        "Cantidad" => "float",
        "Precio" => "float",
        "Total" => "float",
    ];

    public function getTipoOperacionAttribute()
    {
        return $this->TipoVenta == 'D' ? 'Directa' : ($this->TipoVenta == 'P' ? 'Preventa' : $this->TipoCompra->descripcion);
    }

    public function origen()
    {
        return $this->belongsTo(Almacen::class, "IdAlmacenOrigen", "idAlmacen");
    }

    public function destino()
    {
        return $this->belongsTo(Almacen::class, "IdAlmacenDestino", "idAlmacen");
    }

    public function concepto()
    {
        return $this->belongsTo(TipoConcepto::class, "IdTipoConcepto", "idTipoConcepto")->withDefault();
    }

    public function documento()
    {
        return $this->belongsTo(TipoDocumento::class, "DocumentoIdtipo", "idTipoDocumento")->withDefault();
    }

    public function documentoOrigen(){
        return $this->belongsTo(TipoDocumento::class, "OrigenIdTipoNI", "idTipoDocumento")->withDefault();
    }

    public function motivoAnulacion()
    {
        return $this->belongsTo(MotivoAnulacion::class, "IdMotivoAnulacion", "IdMotivoAnulacion");
    }

    public function usuarioAnulacion()
    {
        return $this->belongsTo(User::class, "IdUsuarioAnulacion", "IdUsuario");
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, "IdUsuario", "IdUsuario");
    }

    public function estado()
    {
        return $this->belongsTo(EstadoMovimiento::class, "IdEstadoMovimiento", "IdEstadoMovimiento");
    }

    public function medicoPrescriptor()
    {
        return $this->belongsTo(Medico::class, "IdMedicoPrescriptor", "IdMedico")->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, "IdDiagnostico", "IdDiagnostico");
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, "IdPaciente", "IdPaciente")->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, "IdCuentaAtencion", "IdCuentaAtencion");
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, "IdFuenteFinanciamiento", "IdFuenteFinanciamiento");
    }

    public function tipoVenta()
    {
        return $this->belongsTo(TipoVenta::class, "TipoVenta", "TipoVenta");
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, "IdTipoFinanciamientoV", "IdTipoFinanciamiento");
    }

    public function tipoReceta()
    {
        return $this->belongsTo(TipoReceta::class, "IdTipoRecetaV", "IdTipoReceta");
    }

    public function servicioPaciente()
    {
        return $this->belongsTo(Servicio::class, "IdServicioPacienteV", "IdServicioPaciente");
    }

    public function paquete()
    {
        return $this->belongsTo(Paquete::class, "IdPaqueteV", "IdPaquete");
    }

    public function receta()
    {
        return $this->belongsTo(RecetaFarm::class, "IdRecetaV", "IdReceta");
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, "IdProveedorNI", "IdProveedor");
    }

    public function tipoCompra()
    {
        return $this->belongsTo(FarmTipoCompra::class, "IdTipoCompraNI", "IdTipoCompra")->withDefault();
    }

    public function tipoProceso()
    {
        return $this->belongsTo(TipoProceso::class, "IdTipoProcesoNI", "IdTipoProceso");
    }

    public function comprobantePago()
    {
        return $this->belongsTo(ComprobantePago::class, "IdComprobantePagoNI", "IdComprobantePago");
    }

    public function usuarioModifica()
    {
        return $this->belongsTo(User::class, "IdUsuarioModificaNI", "IdUsuario");
    }

    public function coordinador()
    {
        return $this->belongsTo(User::class, 'IdCoordinadorP', 'IdEmpleado');
    }

    public function tipoSalidaBienInsumo()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class, "IdTipoSalidaBienInsumo", "IdTipoSalidaBienInsumo");
    }

    public function servicioIngreso()
    {
        return $this->belongsTo(Servicio::class, "IdServicioIngreso", "IdServicio")->withDefault();
    }

    public function medicoIngreso()
    {
        return $this->belongsTo(Medico::class, "IdMedicoIngreso", "IdMedico")->withDefault();
    }
}
