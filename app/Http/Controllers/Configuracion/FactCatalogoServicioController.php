<?php

namespace App\Http\Controllers\Configuracion;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContenedorRequest;
use App\Imports\Configuracion\FactCatalogoServicioImport;
use App\Models\Configuracion\FactCatalogoServicios;
use App\Models\Configuracion\FactCatalogoServiciosHosp;
use App\Models\Configuracion\TiposFinanciamiento;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class FactCatalogoServicioController extends Controller
{
    public function migrar(Request $request)
    {
        $request->merge((array)json_decode($request->propiedades));

        $rules = [
            "crear_registro" => "required",
            "reemplazar_des" => "required",
            "precio_cero" => "required",
            "tiposFinanciamiento" => "required",
            "archivo" => "required|file|mimes:xls,xlsx",
        ];

        $attributes = [
            "crear_registro" => "crear nuevos registros",
            "reemplazar_des" => "reemplazar descripción",
            "precio_cero" => "precio cero",
            "tiposFinanciamiento" => "producto / plan",
            "archivo" => "archivo de tarifario",
        ];

        $this->validate($request, $rules, [], $attributes);

        // Capturas propiedades de configuracion
        $crearRegistro = (bool)$request->crear_registro;
        $reemplazarDescrip = (bool)$request->reemplazar_des;
        $precioCero = (bool)$request->precio_cero;
        $actualizarCodigoMinsa = (bool)$request->actualizar_codminsa;
        $tiposFinanciamiento = $request->tiposFinanciamiento;
        $archivo = $request->archivo;

        try {
            DB::beginTransaction();

            $libro = Excel::toArray(new FactCatalogoServicioImport(), $archivo);
            foreach ($libro as $hoja) {
                foreach ($hoja as $fila) {
                    // Extraer datos de celdas de interes
                    $codigo = strval($fila[0]);
                    $descripcion = substr($fila[1], 0, 255);
                    $precio = $fila[2];
                    $codigoMINSA = $fila[3];
                    $seUsaSinPrecio = null;

                    // Buscar producto en base a su codigo
                    $producto = FactCatalogoServicios::where('Codigo', $codigo)->first();

                    // Verificar que el producto exista
                    if ($producto) {

                        // Actualizar estado del producto
                        $producto->idEstado = true;
                        $producto->save();

                        // :: a :: Reemplazar descripcion, si reemplazarDescrip es verdadero
                        if ($reemplazarDescrip) {
                            $producto->Nombre = $descripcion;
                            $producto->save();
                        }

                        // :: b :: Actualizar codigo MINSA, si actualizarCodigoMinsa es verdadero
                        if ($actualizarCodigoMinsa) {
                            $producto->CodMINSA = $codigoMINSA;
                            $producto->save();
                        }

                        // :: c :: Reemplazar valor de seUsaSinPrecio
                        $seUsaSinPrecio = $precioCero;

                        // Recorrer los planes de financiamiento para encontrar informacion asociada al plan
                        foreach ($tiposFinanciamiento as $tipo) {
                            // Identificar tabla pivote entre catalogo, y plan
                            $catalogoPlan = FactCatalogoServiciosHosp::where('IdTipoFinanciamiento', $tipo)
                                ->where('IdProducto', $producto->IdProducto)->first();
                            if ($catalogoPlan) {
                                $catalogoPlan->PrecioUnitario = $precio;
                                $catalogoPlan->Activo = 1;
                                $catalogoPlan->SeUsaSinPrecio = $seUsaSinPrecio;
                                $catalogoPlan->save();
                            } // Si no existe catalogoPlan, se procede a crear el registro
                            else {
                                $catalogoPlan = new FactCatalogoServiciosHosp();
                                $catalogoPlan->PrecioUnitario = $precio;
                                $catalogoPlan->IdProducto = $producto->IdProducto;
                                $catalogoPlan->IdTipoFinanciamiento = $tipo;
                                $catalogoPlan->Activo = true;
                                $catalogoPlan->SeUsaSinPrecio = $seUsaSinPrecio;
                                $catalogoPlan->save();
                            }
                        }

                    } else {
                        // Para crear el producto, verificar que opcion crearRegistro sea verdadero
                        if ($crearRegistro) {

                            $seUsaSinPrecio = $precioCero;

                            // Crear producto, con configuracion por defecto
                            // idPartida: Otros, idCentroCosto = Otros, idServicioGrupo = Otros, idServicioSubGrupo = Otros
                            // idServicioSeccion = 95, idServicioSubSeccion = 649

                            $idPartida = 999;
                            $idCentroCosto = 999;
                            $idServicioGrupo = 9;
                            $idServicioSubGrupo = 28;
                            $idServicioSeccion = 95;
                            $idServicioSubSeccion = 649;

                            $producto = new FactCatalogoServicios();
                            $producto->Codigo = $codigo;
                            $producto->CodigoSIS = $codigoMINSA;
                            $producto->CodMINSA = $codigoMINSA;
                            $producto->Nombre = $descripcion;
                            $producto->NombreMINSA = $descripcion;
                            $producto->IdServicioGrupo = $idServicioGrupo;
                            $producto->IdServicioSubGrupo = $idServicioSubGrupo;
                            $producto->IdServicioSeccion = $idServicioSeccion;
                            $producto->IdServicioSubSeccion = $idServicioSubSeccion;
                            $producto->IdPartida = $idPartida;
                            $producto->IdCentroCosto = $idCentroCosto;
                            $producto->CodMINSAnoActualiza = false;
                            $producto->EsCPT = true;
                            $producto->idEstado = true;
                            $producto->LabResultadoAutomatico = false;
                            $producto->save();

                            Log::crear('@migrar', $producto->getTable(), $producto->IdProducto, "Producto insertado en la migracion");

                            // Obtener planes
                            $planes = TiposFinanciamiento::where('SeIngresPrecios', '1')->where('esSalida', '1')->get();

                            // Insertar precios para los diferentes planes
                            foreach ($planes as $plan) {
                                $tipo = $plan->IdTipoFinanciamiento;

                                if (in_array($tipo, $tiposFinanciamiento)) {
                                    $catalogoPlan = new FactCatalogoServiciosHosp();
                                    $catalogoPlan->IdProducto = $producto->IdProducto;
                                    $catalogoPlan->IdTipoFinanciamiento = $tipo;
                                    $catalogoPlan->Activo = true;
                                    $catalogoPlan->PrecioUnitario = $precio;
                                    $catalogoPlan->SeUsaSinPrecio = $seUsaSinPrecio;
                                    $catalogoPlan->save();
                                } else {
                                    if ($seUsaSinPrecio) {
                                        $catalogoPlan = new FactCatalogoServiciosHosp();
                                        $catalogoPlan->IdProducto = $producto->IdProducto;
                                        $catalogoPlan->IdTipoFinanciamiento = $tipo;
                                        $catalogoPlan->Activo = true;
                                        $catalogoPlan->PrecioUnitario = 0.00;
                                        $catalogoPlan->SeUsaSinPrecio = $seUsaSinPrecio;
                                        $catalogoPlan->save();
                                    }
                                }
                            }
                        }
                    }
                }
            }
            DB::commit();
            return ['status' => 500, 'message' => "Migración satisfactoria - DEBUG"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }


    }
}
