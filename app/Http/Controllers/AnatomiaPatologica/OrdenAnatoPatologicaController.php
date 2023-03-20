<?php

namespace App\Http\Controllers\AnatomiaPatologica;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdenAnatoPatologicaController extends Controller
{
    const IdPuntoCarga = 3;
    public function listarPruebas(Request $request)
    {
        $search = (object)$request->param;
        $idPtoCarga = self::IdPuntoCarga;
        $idTipFinan  = 2;
        //$idTipFinan  = $search->idTipoFinan;
        //1->codigo,    2->descripcion
        $idTipFiltro  = 2;
        $filtro  = "";
        //0->solo Insumos,      1->solo CPT,        2->ambos
        $TipServOfrecido  = 1;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC FactCatalogoServiciosHospFiltraPorPuntoCargaTipoFinanciamiento ?,?,?,?,?", [$idPtoCarga, $idTipFinan, $idTipFiltro, $filtro, $TipServOfrecido]);
        $resultado = collect($resultado);
        $resultado = $resultado->map(function ($item) {
            $item = (array)$item;
            $item['Cantidad'] = 1;
            $item['SubTotal'] = 1;
            $item['Observacion'] = "";
            $item['ResultadoAutomatico'] = 0;
            return $item;
        });
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function listarTiposFinanciamientoFarmacia()
    {
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC TiposFinanciamientoSoloFarmacia");
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function listarRegistranOrden()
    {
        $where = 'dbo.EmpleadosCargos.idCargo =11';
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC EmpleadosDeImagen ?", [$where]);
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function listarMedicoSolicita()
    {
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC LabSeleccionaMedicos");
        $resultado = collect($resultado);
        $resultado = $resultado->map(function ($item) {
            $item = (array)$item;
            $detalles = DB::connection("sqlsrv_sigh")->select("EXEC MedicosXidEmpleado ?", [$item['idEmpleado']]);
            $item['Colegiatura'] = count($detalles) > 0 ? $detalles[0]->Colegiatura : NULL;
            return $item;
        });
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function listarTiposNumeracionHistoria()
    {
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC TiposNumeracionHistoriaSeleccionarTodos");
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function BuscarOrdenServicioPorFechas(Request $request)
    {
        $search = (object)$request->param;
        if ($search->filtrar_cpt) {
            $FechaInicio = $search->fecha_cpt_inicio;
            $FechaFin = $search->fecha_cpt_inicio;
            $lnUsandoFmovimiento = 0;
        } else {
            $FechaInicio = $search->fecha_movim_inicio;
            $FechaFin = $search->fecha_movim_fin;
            $lnUsandoFmovimiento = 1;
        }
        //3 = anatomia patologica
        $idPuntoCarga = self::IdPuntoCarga;
        $Paciente = "";
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC FactOrdenServicioPorFechasLabPaciente ?,?,?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga, $Paciente, $lnUsandoFmovimiento]);
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function BuscarOrdenServicioPorFechasComprobante(Request $request)
    {
        $search = (object)$request->param;
        if ($search->filtrar_cpt) {
            $FechaInicio = $search->fecha_cpt_inicio;
            $FechaFin = $search->fecha_cpt_inicio;
        } else {
            $FechaInicio = $search->fecha_movim_inicio;
            $FechaFin = $search->fecha_movim_fin;
        }
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC FacturacionServicioPagosPorFechasComprobante ?,?", [$FechaInicio, $FechaFin]);
        $resultado = collect($resultado);
        $groups = $resultado->where('idPuntoCarga', 3)->groupBy('Boleta')->reverse();
        /*
        $groups = $resultado->groupBy('Boleta')->reverse();
        $groups = $groups->reject(function ($group) {
            $state = $group->contains(function ($value, $key) {
                $query = "select * from FactCatalogoServiciosPtos where idProducto = $value->idProducto and idPuntoCarga = 3";
                $serv = DB::connection("sqlsrv_sigh")->select($query);
                return count($serv)==0;
            });
            return $state;
        });*/
        $groupwithcount = $groups->mapWithKeys(function ($group, $key) {
            return [
                $key =>
                [
                    'Boleta' => $key, // $key is what we grouped by, it'll be constant by each  group of rows
                    'Total' => $group->sum('Total'),
                    'FechaCobranza' => $group[0]->FechaCobranza,
                    'IdComprobantePago' => $group[0]->IdComprobantePago
                    //'lost' => $group->where('result', 'lost')->count(),
                ]
            ];
        });
        return ['status' => 200, 'message' => 'OK', 'resultado' => $groupwithcount ?? []];
    }
    public function BuscarDetalleOrdenAnatomiaPato(Request $request)
    {
        $search = (object)$request->param;
        $idOrden = $search->id_orden;
        $idPuntoCarga = self::IdPuntoCarga;
        $idMovim = $search->id_movimiento;

        $facturaciones = DB::connection("sqlsrv_sigh")->select("EXEC LabFacturacionServicioDespachoFiltraPorIdOrdenIdPuntoCarga ?,?,?", [$idOrden, $idPuntoCarga, $idMovim]);
        $facturaciones = collect($facturaciones);
        $facturaciones =  $facturaciones->map(function ($item) {
            $resultado = DB::connection("sqlsrv_sigh")->select("EXEC PruebaTieneResultado ?,?", [$item->Codigo, $item->idOrden]);
            $resultado_items = DB::connection("sqlsrv_sigh")->select("EXEC PruebaTieneResultadoItems ?,?", [$item->Codigo, $item->idOrden]);
            $item = (array)$item;
            $item['resultado'] = $resultado;
            $item['resultado_items'] = count($resultado_items) > 0 ? $resultado_items[0] : [];
            return $item;
        });
        return ['status' => 200, 'message' => 'OK', 'resultado' => $facturaciones ?? []];
    }
    public function BuscarPruebaTieneResultado(Request $request)
    {
        $search = (object)$request->param;
        $idAnali = $search->id_analisis;
        $idOrden = (int)$search->id_orden;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC PruebaTieneResultado ?,?", [$idAnali, $idOrden]);
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function searchPacientePorId(Request $request)
    {
        $search = (object)$request->param;
        $idPaciente = $search->idPaciente;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC PacientesSeleccionarPorId ?", [$idPaciente]);
        $resultado = collect($resultado);
        $resultado =  $resultado->map(function ($item) {
            $item = (array)$item;
            $dbDate = \Carbon\Carbon::parse($item['FechaNacimiento']);
            $diffYears = \Carbon\Carbon::now()->diffInYears($dbDate);
            $item['Edad'] =  $diffYears;
            return $item;
        });
        return ['status' => 200, 'message' => 'OK', 'resultado' => count($resultado) > 0 ? $resultado[0] : (object)[]];
    }
    public function atencionesSelecionarPorCuenta(Request $request)
    {
        $search = (object)$request->param;
        $nroCuenta = $search->nroCuenta;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC atencionesSelecionarPorCuenta ?", [$nroCuenta]);
        $resultado = collect($resultado);
        if (count($resultado) > 0) {
            $resultado = $resultado->map(function ($item) {
                $servicio = $this->ServiciosSeleccionarPorId($item->IdServicioIngreso);
                $medico_detalles = $this->MedicosXidEmpleado($item->IdEmpleado);
                $item = (array)$item;
                $dbDate = \Carbon\Carbon::parse($item['FechaNacimiento']);
                $diffYears = \Carbon\Carbon::now()->diffInYears($dbDate);
                $item['Edad'] =  $diffYears;
                $item['servicio'] = count($servicio) > 0 ? $servicio[0] : (object)[];
                $item['medico_detalles'] = count($medico_detalles) > 0 ? $medico_detalles[0] : (object)[];
                return $item;
            });
        }
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function BuscarComprobantesPorNroSerie(Request $request)
    {
        $search = (object)$request->param;
        $serie = $search->serie;
        $correlativo = $search->correlativo;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC CajaComprobantePagoServiciosPorNroSerieNroDocumentoConexion ?,?", [$serie, $correlativo]);
        $resultado = collect($resultado);
        $groups = $resultado->groupBy('idOrdenPago');
        $groupwithcount = $groups->mapWithKeys(function ($group, $key) {
            return [
                [
                    'idOrdenPago'        => $key, // $key is what we grouped by, it'll be constant by each  group of rows
                    'IdCuentaAtencion'   => $group[0]->IdCuentaAtencion,
                    'RazonSocial'        => $group[0]->RazonSocial,
                    'detalles'           => $group
                    //'lost' => $group->where('result', 'lost')->count(),
                ]
            ];
        });
        return ['status' => 200, 'message' => 'OK', 'resultado' => $groupwithcount ?? []];
    }
    public function BuscarRecetasConCabeceraYdetalleSoloCpt(Request $request)
    {
        $search = (object)$request->param;
        $nroReceta = $search->nroReceta;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC RecetasConCabeceraYdetalleSoloCpt ?", [$nroReceta]);
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function registrarOrden(Request $request)
    {
        $search = (object)$request->param;
        $MovTipo = 'S';
        // 1 = Ingresos, 2 = Salida por Deterioro, vencimiento, 3 = Salida por realización de prueba;
        $IdTipoConcepto = 3;
        $IdUsuario = $search->IdUsuario;
        // 0 = Anulado, 1 = Atendido, 2 = Registrado;
        $IdLabEstado = 2;
        $nroMov = $this->RegistrarMovimiento($MovTipo, $IdTipoConcepto, $IdUsuario, $IdLabEstado);
        //Auditoria::RegistrarVSIGH($IdUsuario, 'A', $nroMov, 'LabMovimiento', 1312, $request->ip(), '');
    }
    //privates
    private function ServiciosSeleccionarPorId(Int $id)
    {
        return DB::connection("sqlsrv_sigh")->select("EXEC ServiciosSeleccionarPorId ?", [$id]);
    }
    private function MedicosXidEmpleado(Int $id)
    {
        return DB::connection("sqlsrv_sigh")->select("EXEC MedicosXidEmpleado ?", [$id]);
    }
    private function RegistrarMovimiento(String $MovTipo, Int $IdTipoConcepto, Int $IdUsuario, Int $IdLabEstado)
    {
        $Fecha = Carbon::now()->format('Y-m-d H:i:s');
        $id = DB::connection("sqlsrv_sigh")->table('LabMovimiento')->insertGetId(
            [
                'MovTipo' => $MovTipo, 'IdTipoConcepto' => $IdTipoConcepto,
                'IdPuntoCarga' => self::IdPuntoCarga, 'Fecha' =>  $Fecha,
                'IdUsuario' => $IdUsuario, 'IdLabEstado' => $IdLabEstado
            ]
        );
        return $id;
    }
}
