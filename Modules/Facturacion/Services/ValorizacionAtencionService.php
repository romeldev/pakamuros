<?php

namespace Modules\Facturacion\Services;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Database\Eloquent\Collection;
use Modules\Facturacion\Models\EstadoValorizacion;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Facturacion\Models\Valorizacion;
use Modules\Facturacion\Models\ValorizacionDetalle;

class ValorizacionAtencionService {

    private Atencion $recurso;

    private Valorizacion $valorizacion;

    public static function calculate(int $idRecurso): Valorizacion
    {
        $model = new self($idRecurso);
        return $model->calculateValorizacion();
    }

    public function __construct($idRecurso = null) {
        $this->valorizacion = new Valorizacion();
        $this->valorizacion->FechaRegistro = now();
        $this->valorizacion->IdEstado = EstadoValorizacion::REGISTRADO;
        $this->valorizacion->TipoRecurso = Valorizacion::TIPO_RECURSO_ATENCION;
        $this->valorizacion->IdRecurso = null;
        $this->valorizacion->CodigoRecurso = null;
        $this->valorizacion->IdUsuarioRegistro = auth()->id();
        $this->valorizacion->Observacion = null;
        $this->valorizacion->Total = 0;

        if($idRecurso) $this->loadRecurso($idRecurso);
    }

    public function loadRecurso(int $id)
    {
        $recurso = Atencion::find($id);
        if($recurso==null) throw new \Exception("El recurso \"Atencion\" con ID: {$id} no existe");
        $this->recurso = $recurso;

        $this->valorizacion->IdRecurso = $this->recurso->IdAtencion;
        $this->valorizacion->CodigoRecurso = $this->recurso->IdCuenta;
    }

    public function calculateValorizacion(): Valorizacion
    {
        $array = [];

        // RECETAS DE FARMACIA
        foreach($this->recurso->RecetasFarm as $receta)
        {
            $idTipoFinanciamiento = $this->recurso->IdTipoFinanciamiento;
            $fechaRegistro = $receta->FechaReceta;

            foreach($receta->Detalles as $recetaDetalle)
            {
                $producto = $recetaDetalle->Item;
                $precio = $producto->Precios()->where('IdTipoFinanciamiento', $idTipoFinanciamiento)->first();
                
                $valorizacionDetalle = new ValorizacionDetalle();
                $valorizacionDetalle->Fecha = $fechaRegistro;
                $valorizacionDetalle->TipoProducto = 'B';
                $valorizacionDetalle->IdFinanciamiento = $idTipoFinanciamiento;
                $valorizacionDetalle->IdProducto = $producto->IdProducto;
                $valorizacionDetalle->Precio = $precio? $precio->PrecioUnitario: 0;
                $valorizacionDetalle->CantidadSolicitada = $recetaDetalle->CantidadPedida;
                $valorizacionDetalle->CantidadDespachada = $recetaDetalle->CantidadDespachada;
                $valorizacionDetalle->TotalSolicitado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadSolicitada;
                $valorizacionDetalle->TotalDespachado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadDespachada;
                $valorizacionDetalle->IdDiagnostico = $recetaDetalle->idDiagnostico;
                $valorizacionDetalle->EsManual = false;
                $valorizacionDetalle->Excluir = false;
                $valorizacionDetalle->Observacion = null;
                $valorizacionDetalle->Descripcion = trim($producto->Nombre);

                $array[] = $valorizacionDetalle;
            }
        }

        // RECETAS DE SERVICIOS
        foreach($this->recurso->RecetasServ as $receta)
        {
            $idTipoFinanciamiento = $this->recurso->IdTipoFinanciamiento;
            $fechaRegistro = $receta->FechaReceta;


            $cuentasEjecucion = Atencion::where('IdRecetaV', $receta->idReceta)
                ->with(['Procedimientos'])
                ->get();

            foreach($receta->Detalles as $recetaDetalle)
            {
                $producto = $recetaDetalle->Item;
                $precio = $producto->Precios()->where('IdTipoFinanciamiento', $idTipoFinanciamiento)->first();


                // Bucar la ejecucion del procedimiento en las cuentas que dependen de la receta
                $recetaDetalleEjecucion = null;
                foreach($cuentasEjecucion as $cuentaEjecucion)
                {
                    $recetaDetalleEjecucion = $cuentaEjecucion->Procedimientos->where('IdProducto', $producto->IdProducto)->first();
                    if($recetaDetalleEjecucion) break;
                }

                $cantidadDespachada = 0;
                if($recetaDetalleEjecucion){
                    $cantidadDespachada = $recetaDetalleEjecucion->CantidadEjecutada;
                    $fechaRegistro = $recetaDetalleEjecucion->FechaRegistro;
                }

                $valorizacionDetalle = new ValorizacionDetalle();
                $valorizacionDetalle->Fecha = $fechaRegistro;
                $valorizacionDetalle->TipoProducto = 'S';
                $valorizacionDetalle->IdFinanciamiento = $idTipoFinanciamiento;
                $valorizacionDetalle->IdProducto = $producto->IdProducto;
                $valorizacionDetalle->Precio = $precio? $precio->PrecioUnitario: 0;
                $valorizacionDetalle->CantidadSolicitada = $recetaDetalle->CantidadPedida;
                $valorizacionDetalle->CantidadDespachada = $cantidadDespachada;
                $valorizacionDetalle->TotalSolicitado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadSolicitada;
                $valorizacionDetalle->TotalDespachado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadDespachada;
                $valorizacionDetalle->IdDiagnostico = $recetaDetalle->idDiagnostico;
                $valorizacionDetalle->EsManual = false;
                $valorizacionDetalle->Excluir = false;
                $valorizacionDetalle->Observacion = null;
                $valorizacionDetalle->Descripcion = trim($producto->Nombre);

                $array[] = $valorizacionDetalle;
            }
        }

        // PROCEDIMIENTOS
        foreach($this->recurso->Procedimientos as $procedimiento)
        {
            $idTipoFinanciamiento = $this->recurso->IdTipoFinanciamiento;
            $fechaRegistro = $procedimiento->FechaRegistro;
            $producto = $procedimiento->Producto;
            $precio = $producto->Precios()->where('IdTipoFinanciamiento', $idTipoFinanciamiento)->first();

            $valorizacionDetalle = new ValorizacionDetalle();
            $valorizacionDetalle->Fecha = $fechaRegistro;
            $valorizacionDetalle->TipoProducto = 'S';
            $valorizacionDetalle->IdFinanciamiento = $idTipoFinanciamiento;
            $valorizacionDetalle->IdProducto = $producto->IdProducto;
            $valorizacionDetalle->Precio = $precio? $precio->PrecioUnitario: 0;
            $valorizacionDetalle->CantidadSolicitada = $procedimiento->CantidadSolicitada;
            $valorizacionDetalle->CantidadDespachada = $procedimiento->CantidadEjecutada?? 0;
            $valorizacionDetalle->TotalSolicitado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadSolicitada;
            $valorizacionDetalle->TotalDespachado = $valorizacionDetalle->Precio * $valorizacionDetalle->CantidadDespachada;
            $valorizacionDetalle->IdDiagnostico = $procedimiento->IdDiagnostico;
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
