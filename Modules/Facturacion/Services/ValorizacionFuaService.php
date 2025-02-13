<?php

namespace Modules\Facturacion\Services;

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Database\Eloquent\Collection;
use Modules\CentroQuirurgico\Models\CatalogoMedicamento;
use Modules\Facturacion\Models\EstadoValorizacion;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Facturacion\Models\Valorizacion;
use Modules\Facturacion\Models\ValorizacionDetalle;
use Modules\SISPRO\Models\Fua;

class ValorizacionFuaService {

    private Fua $fua;

    private Valorizacion $valorizacion;

    public static function calculate(int $idFua): Valorizacion
    {
        $model = new self($idFua);
        return $model->calculateValorizacion();
    }

    public function __construct($idFua = null, $fechaRegistro=null, $idUsuarioRegistro=null) {
        $this->valorizacion = new Valorizacion();
        $this->valorizacion->FechaRegistro = $fechaRegistro?? now();
        $this->valorizacion->IdEstado = EstadoValorizacion::REGISTRADO;
        $this->valorizacion->TipoRecurso = Valorizacion::TIPO_RECURSO_FUA;
        $this->valorizacion->IdRecurso = null;
        $this->valorizacion->CodigoRecurso = null;
        $this->valorizacion->IdUsuarioRegistro = $idUsuarioRegistro?? auth()->id();
        $this->valorizacion->Observacion = null;
        $this->valorizacion->Total = 0;

        if($idFua) $this->loadFua($idFua);
    }

    public function loadFua(int $id)
    {
        $fua = Fua::find($id);
        if($fua==null) throw new \Exception("El fua con ID: {$id} no existe");
        $this->fua = $fua;

        $this->valorizacion->IdRecurso = $this->fua->IdFua;
        $this->valorizacion->CodigoRecurso = $this->fua->Lote.'-'.$this->fua->Correlativo;
    }

    public function calculateValorizacion(): Valorizacion
    {
        $array = [];

        // INSUMOS
        foreach($this->fua->FuaInsumos as $fuaInsumo)
        {
            $producto = CatalogoBienInsumo::where('Codigo', $fuaInsumo->Codigo)->first();
            $precio = $producto->Precios()->where('IdTipoFinanciamiento', TipoFinanciamiento::SIS)->first();
            $diagnostico = Diagnostico::where('CodigoSis', $fuaInsumo->CodigoDiagnostico)->first();

            $valorizacionDetalle = new ValorizacionDetalle();
            $valorizacionDetalle->Fecha = $this->valorizacion->FechaRegistro;
            $valorizacionDetalle->TipoProducto = 'B';
            $valorizacionDetalle->IdFinanciamiento = TipoFinanciamiento::SIS;
            $valorizacionDetalle->IdProducto = $producto->IdProducto;
            $valorizacionDetalle->Precio = $precio? $precio->PrecioUnitario: 0;
            $valorizacionDetalle->CantidadSolicitada = $fuaInsumo->CantidadPrescrita;
            $valorizacionDetalle->CantidadDespachada = $fuaInsumo->CantidadEntregada;
            $valorizacionDetalle->TotalSolicitado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadSolicitada;
            $valorizacionDetalle->TotalDespachado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadDespachada;
            $valorizacionDetalle->IdDiagnostico = $diagnostico? $diagnostico->IdDiagnostico: null;
            $valorizacionDetalle->EsManual = false;
            $valorizacionDetalle->Excluir = false;
            $valorizacionDetalle->Observacion = null;
            $valorizacionDetalle->Descripcion = trim($producto->Nombre);

            $array[] = $valorizacionDetalle;
        }

        // MEDICAMENTOS
        foreach($this->fua->FuaMedicamentos as $fuaMedicamento)
        {
            $producto = CatalogoBienInsumo::where('Codigo', $fuaMedicamento->Codigo)->first();
            $precio = $producto->Precios()->where('IdTipoFinanciamiento', TipoFinanciamiento::SIS)->first();
            $diagnostico = Diagnostico::where('CodigoSis', $fuaMedicamento->CodigoDiagnostico)->first();

            $valorizacionDetalle = new ValorizacionDetalle();
            $valorizacionDetalle->Fecha = $this->valorizacion->FechaRegistro;
            $valorizacionDetalle->TipoProducto = 'B';
            $valorizacionDetalle->IdFinanciamiento = TipoFinanciamiento::SIS;
            $valorizacionDetalle->IdProducto = $producto->IdProducto;
            $valorizacionDetalle->Precio = $precio? $precio->PrecioUnitario: 0;
            $valorizacionDetalle->CantidadSolicitada = $fuaMedicamento->CantidadPrescrita;
            $valorizacionDetalle->CantidadDespachada = $fuaMedicamento->CantidadEntregada;
            $valorizacionDetalle->TotalSolicitado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadSolicitada;
            $valorizacionDetalle->TotalDespachado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadDespachada;
            $valorizacionDetalle->IdDiagnostico = $diagnostico? $diagnostico->IdDiagnostico: null;
            $valorizacionDetalle->EsManual = false;
            $valorizacionDetalle->Excluir = false;
            $valorizacionDetalle->Observacion = null;
            $valorizacionDetalle->Descripcion = trim($producto->Nombre);

            $array[] = $valorizacionDetalle;
        }

        // PROCEDIMIENTOS
        foreach($this->fua->FuaProcedimientos as $fuaProcedimiento)
        {
            $producto = CatalogoServicio::where('CodigoCpt', $fuaProcedimiento->Codigo)->first();
            $precio = $producto->Precios()->where('IdTipoFinanciamiento', TipoFinanciamiento::SIS)->first();
            $diagnostico = Diagnostico::where('CodigoSis', $fuaProcedimiento->CodigoDiagnostico)->first();

            $valorizacionDetalle = new ValorizacionDetalle();
            $valorizacionDetalle->Fecha = $this->valorizacion->FechaRegistro;
            $valorizacionDetalle->TipoProducto = 'S';
            $valorizacionDetalle->IdFinanciamiento = TipoFinanciamiento::SIS;
            $valorizacionDetalle->IdProducto = $producto->IdProducto;
            $valorizacionDetalle->Precio = $precio? $precio->PrecioUnitario: 0;
            $valorizacionDetalle->CantidadSolicitada = $fuaProcedimiento->CantidadPrescrita;
            $valorizacionDetalle->CantidadDespachada = $fuaProcedimiento->CantidadEjecutada;
            $valorizacionDetalle->TotalSolicitado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadSolicitada;
            $valorizacionDetalle->TotalDespachado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadDespachada;
            $valorizacionDetalle->IdDiagnostico = $diagnostico? $diagnostico->IdDiagnostico: null;
            $valorizacionDetalle->EsManual = false;
            $valorizacionDetalle->Excluir = false;
            $valorizacionDetalle->Observacion = null;
            $valorizacionDetalle->Descripcion = trim($producto->Nombre);

            $array[] = $valorizacionDetalle;
        }

        $collection = new Collection($array);
        $this->valorizacion->setRelation('ValorizacionDetalles', $collection);
        $this->valorizacion->Total = $collection->sum('Total');

        return  $this->valorizacion;
    }
}
