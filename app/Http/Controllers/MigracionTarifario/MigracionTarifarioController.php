<?php

namespace App\Http\Controllers\MigracionTarifario;

use App\Http\Controllers\Controller;
use App\Models\MigracionTarifario\CatalogoMinsa;
use App\Models\MigracionTarifario\EspecialidadCE;
use App\Models\MigracionTarifario\FactCatalogoServicios;
use App\Models\MigracionTarifario\FactCatalogoServiciosGrupo;
use App\Models\MigracionTarifario\FactCatalogoServiciosHosp;
use App\Models\MigracionTarifario\FactCatalogoServiciosSeccion;
use App\Models\MigracionTarifario\FactCatalogoServiciosSubGrupo;
use App\Models\MigracionTarifario\FactCatalogoServiciosSubSeccion;
use App\Models\MigracionTarifario\TarifarioProvisional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MigracionTarifarioController extends Controller
{
    public function migrar()
    {
        $this->limpiarDatos();
        echo "<ol>";
        echo "<li>Limpieza de datos inicial realizada satisfactoriamente. </li>";
        $this->migracionCatalogoMinsa();
        echo "<li>Migración de catalogo MINSA satisfactorio. </li>";
        $this->migrarTarifarioProvisionalPendiente();
        echo "<li>Migración de ítems de tarifario provisional pendiente de migrar. </li>";
        $this->tarifarioProvisionalActivo();
        echo "<li>Ítems del tarifario provisional marcados como activos. </li>";
        $this->cambiarProductosConsulta();
        echo "<li>Los productos de consulta fueron modificados satisfactoriamente.</li>";
        $this->copiarPrecios();
        echo "<li>Precio copiados satisfactoriamente.</li>";
        $this->insertarPreciosFactHosp();
        echo "<li>Precios Fact Hosp registrados satisfactoriamente.</li>";
        echo "</ol>";
    }

    public function status()
    {
        echo "El controlador de migracion se encuentra disponible.";
    }

    public function clonarProductosConsulta()
    {
        $target = FactCatalogoServicios::where('Codigo', '99202')->first();

        $arrayConcatenar = [
            "PEDIATRIA",
            "NEONATOLOGIA",
            "CIRUGIA PEDIATRICA",
            "CIRUGIA GENERAL",
            "MEDICINA GENERAL",
            "MEDICINA INTERNA",
            "UROLOGIA",
            "GINECOLOGIA",
            "OBSTETRICIA",
            "NEUROLOGIA",
            "CARDIOLOGIA",
            "OFTALMOLOGIA",
            "TRAUMATOLOGIA",
            "PSIQUIATRIA",
            "CRED Y PAI",
            "CRED O VACUNA (LIC. ENFERMERIA)",
            "NUTRICIONAL",
            "PROCETSS"
        ];

        $letraCodigoConcatena = "A";
        foreach ($arrayConcatenar as $textoConcatenar)
        {
            $item = $target->replicate();
            $item->Codigo = $target->Codigo.$letraCodigoConcatena;
            $item->Nombre = $target->Nombre ." - ".$textoConcatenar;
            $item->save();

            // Copiar Precios
            $preciosObjects = FactCatalogoServiciosHosp::where('IdProducto', $target->IdProducto)->get();
            foreach ($preciosObjects as $precioObject)
            {
                $hosp = $precioObject->replicate();
                $hosp->IdProducto = $item->IdProducto;
                $hosp->save();
            }

            $letraCodigoConcatena = ++$letraCodigoConcatena;
        }

    }

    private function limpiarDatos()
    {
        // BORRAR MIGRACION PREVIA
        DB::connection("sqlsrv_sigh")->delete("delete from SIGH.dbo.FactCatalogoServiciosHosp");
        DB::connection("sqlsrv_sigh")->delete("delete from SIGH.dbo.FactCatalogoServicios where IdProducto>=51382");
        DB::connection("sqlsrv_sigh")->delete("delete from SIGH.dbo.FactCatalogoServiciosSubSeccion where IdServicioSubSeccion>=537");
        DB::connection("sqlsrv_sigh")->delete("delete from SIGH.dbo.FactCatalogoServiciosSeccion where IdServicioSeccion>=80");
        DB::connection("sqlsrv_sigh")->delete("delete from SIGH.dbo.FactCatalogoServiciosSubGrupo where IdServicioSubGrupo>=26");
        DB::connection("sqlsrv_sigh")->delete("delete from SIGH.dbo.FactCatalogoServiciosGrupo where IdServicioGrupo>=7");
    }

    private function actualizarPrecioPorProducto($IdProducto)
    {
        $itemFacturacion = FactCatalogoServicios::find($IdProducto);
        $itemTarifario = TarifarioProvisional::where('codigo', $itemFacturacion->Codigo)->first();
        if (isset($itemTarifario)) {
            // Actualizar nombre en tarifario
            $itemFacturacion->Nombre = $itemTarifario->descrip_larga;
            $itemFacturacion->save();

            // :: Precios para tarifario particular
            $tiposFinanciamientos = [15, 3, 12, 1, 18, 4, 19, 13, 2, 17, 11, 20, 14];

            foreach ($tiposFinanciamientos as $tipoFinanciamiento) {
                /*
                 * 12 = Clinica pagantes
                 * 1 = Particular
                 * 18 = Convenios privados
                 * 4 = Convenios publicos
                 * 19 = Clinicas convenios
                 * 17 = Essalud Particular
                 * 11 = Particular EMER - HOSP
                 * 20 = SaludPol
                 */

                if (in_array($tipoFinanciamiento, [12, 1, 18, 4, 19, 17, 11, 20])) {
                    $this->insertarPrecioTarifario($tipoFinanciamiento, $itemFacturacion->IdProducto, $itemTarifario->precio);
                } // 2 = SIS
                else if (in_array($tipoFinanciamiento, [2])) {
                    $this->insertarPrecioTarifario($tipoFinanciamiento, $itemFacturacion->IdProducto, 0.00);
                } /*
                 * 15 = SOAT MAPFRE
                 * 3  = SOAT
                 * 13 = SOAT RIMAC
                 * 14 = SOAT PACIFICO
                 */
                else {
                    $this->insertarPrecioTarifario($tipoFinanciamiento, $itemFacturacion->IdProducto, 0.00);
                }
            }

            // Actualizar estados en migracion
            TarifarioProvisional::where('codigo', $itemFacturacion->Codigo)->update(["migracion_realizada" => 1]);
        }
    }

    private function insertarPrecioTarifario($IdTipoFinanciamiento, $IdProducto, $precio)
    {
        $precioParticular = new FactCatalogoServiciosHosp();
        $precioParticular->PrecioUnitario = $precio;
        $precioParticular->IdProducto = $IdProducto;
        $precioParticular->IdTipoFinanciamiento = $IdTipoFinanciamiento;
        $precioParticular->Activo = 1;
        $precioParticular->SeUsaSinPrecio = ($precio <= 0.00) ? 1 : 0;
        $precioParticular->save();
    }

    // Paso 1
    public function migracionCatalogoMinsa()
    {
        try {
            $targetGrupos = DB::select("select distinct grupo_cod, grupo_des from catalogo_minsa");
            foreach ($targetGrupos as $targetGrupo) {
                // Crear nuevo grupo
                $grupo = new FactCatalogoServiciosGrupo();
                $query = "select max(IdServicioGrupo)+1 as id_insertar from FactCatalogoServiciosGrupo";
                $grupo->IdServicioGrupo = DB::connection("sqlsrv_sigh")->select($query)[0]->id_insertar;
                $query = "select top 1 CHAR(ASCII(Codigo)+1) as codigo_insertar from FactCatalogoServiciosGrupo order by IdServicioGrupo desc";
                $grupo->Codigo = DB::connection("sqlsrv_sigh")->select($query)[0]->codigo_insertar;
                $grupo->Descripcion = $targetGrupo->grupo_des;
                $grupo->save();

                // Crear nuevo sub-grupo
                $letraSubGrupoInicial = "A";
                $subGrupo = new FactCatalogoServiciosSubGrupo();
                $query = "select max(IdServicioSubGrupo)+1 as id_insertar from FactCatalogoServiciosSubGrupo";
                $subGrupo->IdServicioSubGrupo = DB::connection("sqlsrv_sigh")->select($query)[0]->id_insertar;
                $subGrupo->Codigo = $grupo->Codigo . $letraSubGrupoInicial;
                $subGrupo->Descripcion = $targetGrupo->grupo_des;
                $subGrupo->IdServicioGrupo = $grupo->IdServicioGrupo;
                $subGrupo->save();

                // Buscar $targetSecciones
                $targetSecciones = DB::select("select distinct seccion_cod, seccion_des from catalogo_minsa where grupo_cod = " . $targetGrupo->grupo_cod);

                // Crear secciones
                $letraSeccionInicial = "A";
                foreach ($targetSecciones as $targetSeccion) {
                    $seccion = new FactCatalogoServiciosSeccion();
                    $query = "select max(IdServicioSeccion)+1 as id_insertar from FactCatalogoServiciosSeccion";
                    $seccion->IdServicioSeccion = DB::connection("sqlsrv_sigh")->select($query)[0]->id_insertar;
                    $seccion->Codigo = $subGrupo->Codigo . $letraSeccionInicial;
                    $seccion->Descripcion = $targetSeccion->seccion_des;
                    $seccion->IdServicioSubGrupo = $subGrupo->IdServicioSubGrupo;
                    $seccion->save();

                    // Incrementar letras
                    $letraSeccionInicial = ++$letraSeccionInicial;

                    // Crear sub-secciones
                    $targetSubSecciones = DB::select("select distinct subseccion_cod, subseccion_des from catalogo_minsa where seccion_cod = '{$targetSeccion->seccion_cod}'");
                    $numeroSubSeccionInicial = 1;

                    foreach ($targetSubSecciones as $targetSubSeccion) {
                        $subSeccion = new FactCatalogoServiciosSubSeccion();
                        $query = "select max(IdServicioSubSeccion)+1 as id_insertar from FactCatalogoServiciosSubSeccion";
                        $subSeccion->IdServicioSubSeccion = DB::connection("sqlsrv_sigh")->select($query)[0]->id_insertar;
                        $subSeccion->Codigo = $seccion->Codigo . sprintf('%02d', $numeroSubSeccionInicial);;
                        $subSeccion->Descripcion = $targetSubSeccion->subseccion_des;
                        $subSeccion->IdServicioSeccion = $seccion->IdServicioSeccion;
                        $subSeccion->save();

                        // Incrementar correlativo
                        $numeroSubSeccionInicial++;

                        // *****************************************************************************************************************************
                        // ----------------------------------------------------- INSERTAR ITEMS --------------------------------------------------------
                        // *****************************************************************************************************************************
                        $targetItems = CatalogoMinsa::where('subseccion_cod', $targetSubSeccion->subseccion_cod)->get();
                        for ($i = 0; $i < count($targetItems); $i++) {
                            $targetItem = $targetItems[$i];
                            $item = FactCatalogoServicios::where('Codigo', $targetItem->proced_cod)->first() ?? new FactCatalogoServicios();
                            $item->Codigo = $targetItem->proced_cod;
                            $item->Nombre = $targetItem->proced_des;
                            $item->IdServicioGrupo = $subGrupo->IdServicioGrupo;
                            $item->IdServicioSubGrupo = $subGrupo->IdServicioSubGrupo;
                            $item->IdServicioSeccion = $subSeccion->IdServicioSeccion;
                            $item->IdServicioSubSeccion = $subSeccion->IdServicioSubSeccion;
                            $item->IdPartida = 999;
                            $item->IdCentroCosto = 999;
                            $item->CodMINSA = $targetItem->proced_cod;
                            $item->CodMINSAnoActualiza = 0;
                            $item->EsCPT = 1;
                            $item->idOpcs = null;
                            $item->NombreMINSA = $targetItem->proced_des;
                            $item->idEstado = 1;
                            $item->codigoSIS = $targetItem->proced_cod;
                            $item->LabResultadoAutomatico = 0;
                            $item->idProveedor = null;
                            $item->equipoCodigo = null;
                            $item->save();

                            // Indicar que items fueron migrados
                            $targetItem->migracion_realizada = 1;
                            $targetItem->save();

                            // Actualizar precios
                            $this->actualizarPrecioPorProducto($item->IdProducto);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // Paso 2: Migrar aquellos items pendientes del tarifario provisional
    public function migrarTarifarioProvisionalPendiente()
    {
        $grupo = new FactCatalogoServiciosGrupo();
        $grupo->IdServicioGrupo = 9;
        $grupo->Codigo = "I";
        $grupo->Descripcion = "Otros - Grupo";
        $grupo->save();

        $subGrupo = new FactCatalogoServiciosSubGrupo();
        $subGrupo->IdServicioSubGrupo = 28;
        $subGrupo->Descripcion = "Otros - Subgrupo";
        $subGrupo->IdServicioGrupo = $grupo->IdServicioGrupo;
        $subGrupo->Codigo = "IA";
        $subGrupo->save();

        $seccion = new FactCatalogoServiciosSeccion();
        $seccion->IdServicioSeccion = 95;
        $seccion->Codigo = "IAA";
        $seccion->Descripcion = "Otros - Sección";
        $seccion->IdServicioSubGrupo = $subGrupo->IdServicioSubGrupo;
        $seccion->save();

        $subSeccion = new FactCatalogoServiciosSubSeccion();
        $subSeccion->IdServicioSubSeccion = 649;
        $subSeccion->Codigo = 'IAA01';
        $subSeccion->Descripcion = "Otros - Subsección";
        $subSeccion->IdServicioSeccion = $seccion->IdServicioSeccion;
        $subSeccion->save();

        $itemsTarifarioProvisional = TarifarioProvisional::where('migracion_realizada', 0)->get();
        foreach ($itemsTarifarioProvisional as $itemTarifarioProvisional) {
            $item = new FactCatalogoServicios();
            $item->Codigo = $itemTarifarioProvisional->codigo;
            $item->Nombre = $itemTarifarioProvisional->descrip_larga;
            $item->IdServicioGrupo = $subGrupo->IdServicioGrupo;
            $item->IdServicioSubGrupo = $subGrupo->IdServicioSubGrupo;
            $item->IdServicioSeccion = $subSeccion->IdServicioSeccion;
            $item->IdServicioSubSeccion = $subSeccion->IdServicioSubSeccion;
            $item->IdPartida = 999;
            $item->IdCentroCosto = 999;
            $item->CodMINSA = $itemTarifarioProvisional->codigo;
            $item->CodMINSAnoActualiza = 0;
            $item->EsCPT = 1;
            $item->idOpcs = null;
            $item->NombreMINSA = $itemTarifarioProvisional->descrip_larga;
            $item->idEstado = 1;
            $item->codigoSIS = $itemTarifarioProvisional->codigo;
            $item->LabResultadoAutomatico = 0;
            $item->idProveedor = null;
            $item->equipoCodigo = null;
            $item->save();

            // Indicar que items fueron migrados
            $itemTarifarioProvisional->migracion_realizada = 1;
            $itemTarifarioProvisional->save();

            // Crear precios
            $this->actualizarPrecioPorProducto($item->IdProducto);
        }
    }

    // Paso 3: Solamente dejar activos aquellos items del tarifario provisional
    public function tarifarioProvisionalActivo()
    {
        $itemsTarifarioProvisional = TarifarioProvisional::pluck('codigo');
        DB::connection("sqlsrv_sigh")->update("update FactCatalogoServicios set idEstado = 0");
        FactCatalogoServicios::whereIn("Codigo", $itemsTarifarioProvisional)->update(["IdEstado" => 1]);
        DB::connection("sqlsrv_sigh")->update("update FactCatalogoServicios set Nombre = REPLACE(CAST(Nombre as Varchar(1000)), 'Á', 'A')");
        DB::connection("sqlsrv_sigh")->update("update FactCatalogoServicios set Nombre = REPLACE(CAST(Nombre as Varchar(1000)), 'É', 'E')");
        DB::connection("sqlsrv_sigh")->update("update FactCatalogoServicios set Nombre = REPLACE(CAST(Nombre as Varchar(1000)), 'Í', 'I')");
        DB::connection("sqlsrv_sigh")->update("update FactCatalogoServicios set Nombre = REPLACE(CAST(Nombre as Varchar(1000)), 'Ó', 'O')");
        DB::connection("sqlsrv_sigh")->update("update FactCatalogoServicios set Nombre = REPLACE(CAST(Nombre as Varchar(1000)), 'Ú', 'U')");
    }

    public function cambiarProductosConsulta()
    {
        // 55 = CONSULTA EXTERNA
        $idEspecialidadesCE = $this->getIdEspecialidadesCEPorDepartamento(55);
        $idProducto = 50267;
        EspecialidadCE::whereIn("IdEspecialidadCE", $idEspecialidadesCE)->update(["IdProductoConsulta" => $idProducto, "IdProductoInterconsulta" => $idProducto]);
        FactCatalogoServicios::find($idProducto)->update(["IdEstado" => 1]);

        // 58 = EMERGENCIA
        $idEspecialidadesCE = $this->getIdEspecialidadesCEPorDepartamento(58);
        $idProducto = 4598;
        EspecialidadCE::whereIn("IdEspecialidadCE", $idEspecialidadesCE)->update(["IdProductoConsulta" => $idProducto, "IdProductoInterconsulta" => $idProducto]);
        FactCatalogoServicios::find($idProducto)->update(["IdEstado" => 1]);

        // 57 = ESTRATEGIAS SANITARIAS
        $idEspecialidadesCE = $this->getIdEspecialidadesCEPorDepartamento(57);
        $idProducto = 50982;
        EspecialidadCE::whereIn("IdEspecialidadCE", $idEspecialidadesCE)->update(["IdProductoConsulta" => $idProducto, "IdProductoInterconsulta" => $idProducto]);
        FactCatalogoServicios::find($idProducto)->update(["IdEstado" => 1]);
    }

    public function insertarPreciosFactHosp()
    {
        $idsProductos = [4583, 5940, 5949, 50980, 50982, 51342, 51348];
        foreach ($idsProductos as $idProducto)
        {
            $tiposFinanciamientos = [15, 3, 12, 1, 18, 4, 19, 13, 2, 17, 11, 20, 14];

            foreach ($tiposFinanciamientos as $tipoFinanciamiento)
            {
                $precio = 0.00;

                /*
                 * 12 = Clinica pagantes
                 * 1 = Particular
                 * 18 = Convenios privados
                 * 4 = Convenios publicos
                 * 19 = Clinicas convenios
                 * 17 = Essalud Particular
                 * 11 = Particular EMER - HOSP
                 * 20 = SaludPol
                 */

                if (in_array($tipoFinanciamiento, [12, 1, 18, 4, 19, 17, 11, 20]))
                {
                    $this->insertarPrecioTarifario($tipoFinanciamiento, $idProducto, $precio);
                } // 2 = SIS
                else if (in_array($tipoFinanciamiento, [2])) {
                    $this->insertarPrecioTarifario($tipoFinanciamiento, $idProducto, 0.00);
                } /*
                 * 15 = SOAT MAPFRE
                 * 3  = SOAT
                 * 13 = SOAT RIMAC
                 * 14 = SOAT PACIFICO
                 */
                else {
                    $this->insertarPrecioTarifario($tipoFinanciamiento, $idProducto, 0.00);
                }
            }
        }
    }

    private function getIdEspecialidadesCEPorDepartamento($idDepartamento)
    {
        $idEspecialidadesCE = collect(DB::connection("sqlsrv_sigh")->select("select * from Especialidades e inner join EspecialidadCE ece on e.IdEspecialidad = ece.IdEspecialidad where e.IdDepartamento = $idDepartamento"))->pluck('IdEspecialidadCE');
        return $idEspecialidadesCE;
    }

    public function copiarPrecios()
    {
        $this->copiarPrecioDeOtroProducto(58252, 4690);
    }

    private function copiarPrecioDeOtroProducto($idProductoOrigen, $idProductoDestino)
    {
        $precios = FactCatalogoServiciosHosp::where('IdProducto', $idProductoOrigen)->get();
        FactCatalogoServiciosHosp::where('IdProducto', $idProductoDestino)->delete();
        foreach ($precios as $precio) {
            $precioParticular = new FactCatalogoServiciosHosp();
            $precioParticular->PrecioUnitario = $precio->PrecioUnitario;
            $precioParticular->IdProducto = $idProductoDestino;
            $precioParticular->IdTipoFinanciamiento = $precio->IdTipoFinanciamiento;
            $precioParticular->Activo = $precio->Activo;
            $precioParticular->SeUsaSinPrecio = $precio->SeUsaSinPrecio;
            $precioParticular->save();
        }
    }
}
