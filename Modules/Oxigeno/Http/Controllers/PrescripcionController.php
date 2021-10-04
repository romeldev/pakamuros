<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;
use App\Http\Requests\Oxigeno\PrescripcionRequest;
use App\Models\Auditoria;
use App\Models\Oxigeno\Contenedor;
use App\Models\Oxigeno\Prescripcion;
use App\Models\Oxigeno\PrescripcionControlCal;
use App\Models\Oxigeno\PrescripcionDetalle;
use App\Models\Oxigeno\Produccion;
use App\User;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use SebastianBergmann\Environment\Console;

class PrescripcionController extends Controller
{
    const nElementosPagina = 10;
    const horaCierre = "09:00";
    public function index(Request $request)
    {
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $search = (object) $request->search;
        $tipo = $search->tipo;
        $param = $search->param;
        $estadoBusSelec = $search->estadoBusSelec;
        $estadoQuery = $estadoBusSelec == 0 ? " " : " and v_pres.id_estado = '$estadoBusSelec'";
        $rawQuery = "1 = 1";

        if (strlen($param) > 0) {
            $rawQuery = "$tipo = $param";
            if ($tipo === "ApeNom") {
                $rawQuery = "upper(pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' '
                + COALESCE(pac.PrimerNombre,'')+ ' '
                 + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'')) like upper('%' +'" . $param . "' + '%')";
            }
        }
        $rawQuery = $rawQuery . $estadoQuery;

        $data = Prescripcion::select(
            'v_pres.*',
            DB::raw("pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' ' + COALESCE(pac.PrimerNombre,'')+ ' '
                + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'') AS Paciente"),
            'est.nombre as estado',
            'v_pres.elapsed_time_in_min AS elapsed_time'
        )->with(['contenedores' => function ($query) {
            $query->select('ox_contenedor.id', 'id_tipo_contenedor', 'disponibilidad', 'capacidad', 'serie', 'n_iden_propietario', 'tc.descripcion as tipo')
                ->join('ox_tipo_contenedor as tc', 'id_tipo_contenedor', 'tc.id');
        }])
            ->join(DB::raw('SIGH.dbo.Pacientes AS pac'), 'v_pres.id_paciente', 'pac.IdPaciente')
            ->join('ox_prescripcion_estados AS est', 'v_pres.id_estado', 'est.id')
            ->whereRaw($rawQuery)
            ->orderByRaw("v_pres.fecha_apertura DESC,v_pres.hora_apertura DESC")
            ->paginate($pageSize);
        return ['status' => 200, 'resultado' => $data];
    }
    public function detallesPrescripcion(Request $request)
    {
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $id_atencion = $request->id_atencion;
        // $data = DB::table('ox_prescripciones AS pre')
        $data = PrescripcionDetalle::select(
            'ox_prescripciones.*',
            DB::raw("pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' ' + COALESCE(pac.PrimerNombre,'')+ ' '
                + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'') AS Paciente"),
            DB::raw(
                "
                CASE
                   WHEN ox_prescripciones.id_estado IN (1)
	                    THEN
		                (DATEDIFF(minute, CONVERT(datetime, CONCAT(ox_prescripciones.fecha_apertura,' ', CONVERT(varchar, ox_prescripciones.hora_apertura,108)), 120), GETDATE()))* (ox_prescripciones.cantidad / 1000)
                   ELSE
		                (DATEDIFF(minute, CONVERT(datetime, CONCAT(ox_prescripciones.fecha_apertura,' ', CONVERT(varchar, ox_prescripciones.hora_apertura,108)), 120),
			            CONVERT(datetime, CONCAT(ox_prescripciones.fecha_cierre,' ', CONVERT(varchar, ox_prescripciones.hora_cierre,108)), 120)))* (ox_prescripciones.cantidad / 1000)
                END AS total
                "
            ),
            'est.nombre as estado'
        )->with(['contenedores' => function ($query) {
            $query->select('ox_contenedor.id', 'id_tipo_contenedor', 'disponibilidad', 'capacidad', 'serie', 'n_iden_propietario', 'tc.descripcion as tipo')
                ->join('ox_tipo_contenedor as tc', 'id_tipo_contenedor', 'tc.id');
        }])
            ->join(DB::raw('SIGH.dbo.Pacientes AS pac'), 'ox_prescripciones.id_paciente', 'pac.IdPaciente')
            ->join('ox_prescripcion_estados AS est', 'ox_prescripciones.id_estado', 'est.id')
            ->whereRaw("ox_prescripciones.id_atencion = $id_atencion")
            ->orderByRaw("ox_prescripciones.fecha_apertura DESC,ox_prescripciones.hora_apertura DESC")
            ->paginate($pageSize);
        return ['status' => 200, 'resultado' => $data];
    }
    public function flujoConsumoSelect()
    {
        $resultado = DB::table("ox_flujo_consumo")
            ->select("ox_flujo_consumo.*", DB::raw("STR(cantidad, 4, 2) + ' ' + unidad_medida AS descripcion"))->get();
        return ['status' => 200, 'message' => 'OK', 'resultados' => $resultado ?? []];
    }
    public function prescriptoresSelect()
    {
        $data = DB::connection('sqlsrv_sigh')->table('Empleados AS emp')
            ->select('emp.IdEmpleado', DB::raw("emp.ApellidoPaterno + ' ' + emp.ApellidoMaterno + ' ' + COALESCE(emp.Nombres,'') AS ApellidosNombres"),)
            ->join('Medicos AS med', 'emp.IdEmpleado', 'med.IdEmpleado')
            ->where([['emp.esActivo', '=', 1]])
            ->orderByRaw('emp.ApellidoPaterno ASC, emp.ApellidoMaterno ASC, emp.Nombres ASC')
            ->get();
        return ['status' => 200, 'resultados' => $data];
    }
    /**
     * Muestre una lista de todo el personal.
     *
     * @return \Illuminate\Http\Response
     */
    public function listarAllSelect()
    {
        $personal = User::select('Empleados.IdEmpleado', 'DNI', DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS ApellidosNombres"))
            ->get();

        return ['status' => 200, 'message' => 'OK', 'resultados' => $personal];
    }
    public function Registrar(Request $request)
    {
        $this->validate($request, PrescripcionRequest::rulesStore(), PrescripcionRequest::message(), PrescripcionRequest::attributesPrescripcion());
        DB::beginTransaction();
        $maxId =  PrescripcionDetalle::max('id');
        $request->request->remove('id_empleado_cierre');
        $request->request->remove('fecha_cierre');
        $request->request->remove('hora_cierre');
        try {
            $request->merge([
                'id' => (int) $maxId + 1
            ]);
            //Habilito la inserción de primary key
            DB::unprepared('SET IDENTITY_INSERT ox_prescripciones ON');
            $prescrip = PrescripcionDetalle::create($request->all());
            $prescrip->contenedores()->attach($request['id_contenedores']);
            DB::unprepared('SET IDENTITY_INSERT ox_prescripciones OFF');
            Auditoria::Registrar($request->id_empleado_apertura, 'ox_prescripciones', 'prescripcion_registrar', $request->id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Creado con exito'];
    }

    public function actualizar(Request $request)
    {
        $this->validate($request, PrescripcionRequest::rulesUpdate(), PrescripcionRequest::message());
        DB::beginTransaction();
        try {
            $prescripcion_old                     = PrescripcionDetalle::find($request->id);
            $date1 = $prescripcion_old->carbon_fecha_inicio;
            $date2 = new Carbon($request->fecha_apertura . ' ' . $request->hora_apertura);
            if ($date1->gte($date2)) {
                throw new \Exception("La fecha y hora de apertura no puede ser menor o igual a la fecha y hora de la ultima prescripción");
            }
            if ($prescripcion_old->id_estado != 1) {
                throw new \Exception("La prescripcion no se encuentra abierta");
            }
            $prescripcion                         = $this->replicarPrescripcion($prescripcion_old);
            $prescripcion->fecha_apertura         = $request->fecha_apertura;
            $prescripcion->hora_apertura          = $request->hora_apertura;
            $prescripcion->receta                 = $request->receta;
            $prescripcion->cantidad               = $request->cantidad;
            $prescripcion->id_empleado_prescribe  = $request->id_empleado_prescribe;
            $prescripcion->id_empleado_apertura   = $request->id_empleado_apertura;
            $prescripcion->save();
            $prescripcion->contenedores()->attach($request['id_contenedores']);
            Auditoria::Registrar($request->id_empleado_apertura, 'ox_prescripciones', 'prescripcion_registrar', $prescripcion->id);
            $prescripcion_old->id_estado          = 2;
            $prescripcion_old->fecha_cierre       = $request->fecha_apertura;
            $prescripcion_old->id_empleado_cierre = $request->id_empleado_apertura;
            $prescripcion_old->hora_cierre        = $request->hora_apertura;
            $prescripcion_old->save();
            Auditoria::Registrar($request->id_empleado_apertura, 'ox_prescripciones', 'prescripcion_actualizar', $prescripcion_old->id);

            DB::table('ox_seguimientos_prescripcion')->insert([
                'id_atencion' => $prescripcion->id_atencion,
                'id_empleado' => $request->id_empleado_apertura,
                'fecha_reg'   => Carbon::now()->toDateString(),
                'hora_reg'   => Carbon::now()->toTimeString()
            ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Actualizado con exito'];
    }

    public function cerrar(Request $request)
    {
        $id_emp = $request->id_empleado;
        $id_prescripcion = $request->id_prescripcion;
        $rules = [
            'id_empleado'      => ['required'],
            'id_prescripcion'  => ['required'],
            'fecha_cierre'     => ['required', 'date'],
            'hora_cierre'      => ['required', 'date_format:H:i'],
        ];
        $this->validate($request, $rules, [], []);
        DB::beginTransaction();
        try {
            $fecha_fin      =  new Carbon("$request->fecha_cierre $request->hora_cierre");
            $date           = $fecha_fin->format('Y-m-d');
            $time           = $fecha_fin->format('H:i:s');
            $prescripcion_old                     = PrescripcionDetalle::find($id_prescripcion);
            if ($prescripcion_old->id_estado != 1) {
                throw new \Exception("La prescripcion no se encuentra abierta");
            }
            $prescripcion_old->fecha_cierre       = $date;
            $prescripcion_old->hora_cierre        = $time;
            $prescripcion_old->id_empleado_cierre = $id_emp;
            $prescripcion_old->id_estado = 2;
            $prescripcion_old->save();
            Auditoria::Registrar($id_emp, 'ox_prescripciones', 'prescripcion_cerrar', $prescripcion_old->id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Operación realizada con exito'];
    }
    public function cerrarLote(Request $request)
    {
        $id_emp = $request->id_empleado;
        DB::beginTransaction();
        try {
            $fecha_fin      = Carbon::now();
            $date           = $fecha_fin->format('Y-m-d');
            $time           = $fecha_fin->format('H:i:s');
            $maxNroLote     = 1 + (int) Produccion::max('id');
            /*
            $nroLoteCtrl    = 1 + (int) PrescripcionControlCal::max('lote');
            $maxNroLote     = $nroLotePro > $nroLoteCtrl ? $nroLotePro : $nroLoteCtrl;*/
            //LISTO A LAS PRESCRIPCIONES SIN LOTE
            $prescripcionesNotGroup = PrescripcionDetalle::whereRaw("id_estado IN (1,2)")->get();
            if (count($prescripcionesNotGroup) === 0) {
                throw new \Exception("No se encuentran prescripciones abiertas");
            }
            $prescripciones = $prescripcionesNotGroup->groupBy('id_atencion');
            $cantidadTotal  = 0;

            // OPTENGO EL CONTENEDOR RED
            $contenedor     = Contenedor::find(1);
            foreach ($prescripciones as $key_a => $atencion) {
                foreach ($atencion as $key_p => $presc) {
                    $consumo = $this->calcCantidad($presc->cantidad, $presc->carbon_fecha_inicio, $fecha_fin);
                    $cantidadTotal = $cantidadTotal + $consumo;
                }
            }
            if (round($cantidadTotal, 4) < 0.005) {
                $show = round($cantidadTotal, 4);
                throw new \Exception("La producción de oxigeno $show no se pueden registrar");
            }

            $request->request->add(['IdEmpleado' => $id_emp]);
            $produccion = (object) $request->produccion;
            $produccion->cantidad_llenado = $cantidadTotal;
            $request->merge([
                'produccion' => (array) $produccion
            ]);
            //REGISTRAMOS PRODUCCION TOTAL
            $newProduction = new ProduccionController();
            $newProduction->store($request);


            //REGISTRO EL CONSUMO POR PRESCRIPCIÓN
            foreach ($prescripciones as $key_a => $atencion) {
                $consumo = 0;
                foreach ($atencion as $key_p => $presc) {
                    $fechaFinal = $fecha_fin;
                    if ($presc->id_estado === 2) {
                        $fechaFinal = $presc->carbon_fecha_cierre;
                    }
                    $consu_cal = $this->calcCantidad($presc->cantidad, $presc->carbon_fecha_inicio, $fechaFinal);
                    $this->regControlCalcPorPrescripcion($presc,  $id_emp, $consu_cal, $fechaFinal, $maxNroLote);
                    $consumo = $consumo + $consu_cal;
                }
                $this->regConsumPorPrescripcion($presc, $contenedor, $id_emp, $consumo);
            }
            DB::table('ox_prescripciones')
                ->whereRaw("id_estado = 1")
                ->update([
                    'fecha_last_cal'       => $date,
                    'hora_last_cal'        => $time,
                ]);
            DB::table('ox_prescripciones')
                ->whereRaw("id_estado = 2")
                ->update([
                    'fecha_last_cal'       => $date,
                    'hora_last_cal'        => $time,
                    'fecha_cierre'       => $date,
                    'hora_cierre'        => $time,
                    'id_estado'          => 3
                ]);
            Auditoria::Registrar(
                $id_emp,
                'ox_prescripciones',
                'prescripcion_cerrar_lote',
                0,
                "rango id's: " . $prescripcionesNotGroup->first()->id . "-" . $prescripcionesNotGroup->last()->id
            );
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Operación realizada con exito'];
    }

    public function reporteProduccionDiaria(Request $request)
    {
        $fecha = new Carbon($request->fecha);
        $resultado = DB::connection("sqlsrv")->select("EXEC Ox_ProduccionOxigenoPorFecha ?", [$fecha]);
        $resultado = collect($resultado);
        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        $pdf = new MPDFClass(
            [
                'margin_top'   => 25,
                'margin_bottom' => 20,
                'margin_header'        => 5,
                'margin_footer'        => 5,
            ]
        );
        $title = "REPORTE PRODUCCIÓN DIARIA DE OXIGENO POR PRESCRIPCIONES DIA: $request->fecha";
        $pdf->loadHeaderView('pdf.oxigeno.headerWithoutTitle', compact('title'));
        $pdf->loadViewHeavy('pdf.oxigeno.prescripcionProduccionDiaria', compact('resultado'));
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        //$pdf = PDF::loadView('pdf.hc.citasSolicitadas', compact('historias'));

        return $pdf->stream(date('Y-m-d', strtotime($fecha))  . '.pdf');
    }
    public function reporteProduccionDiariaDetallado(Request $request)
    {
        $fecha = new Carbon($request->fecha);
        $resultado = DB::connection("sqlsrv")->select("EXEC Ox_ProduccionOxigenoPorFechaDetallado ?", [$fecha]);
        $resultado = collect($resultado);
        switch ($request->tipo_flujo) {
            case 1:
                $resultado = $resultado->where('tipo_flujo_contenedor','=','RED');
                break;
            case 2:
                $resultado = $resultado->where('tipo_flujo_contenedor','=','CILINDRO');
                break;

            default:
                # code...
                break;
        }
        $resultado = $this->addContenedoresByPrescripcion($resultado);
        $resultado = $resultado->groupBy('id_atencion');
        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        $pdf = new MPDFClass(
            [
                'margin_top'    => 25,
                'margin_bottom' => 20,
                'margin_header' => 5,
                'margin_footer' => 5,
                "format"        => "A4",
                "orientation"   => "landscape"
            ]
        );
        $title = "REPORTE DETALLADO PRODUCCIÓN DIARIA DE OXIGENO POR PRESCRIPCIONES DIA: $request->fecha";
        $pdf->loadHeaderView('pdf.oxigeno.headerWithoutTitle', compact('title'));
        $pdf->loadViewHeavy('pdf.oxigeno.prescripcionProduccionDiariaDetallado', compact('resultado'));
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        //$pdf = PDF::loadView('pdf.hc.citasSolicitadas', compact('historias'));
        Auditoria::Registrar(
            Auth::user()->IdEmpleado,
            'ox_prescripciones',
            'prescripcion_generar_reporte_diario',
            0,
            'fecha: ' . $fecha
        );
        return $pdf->stream(date('Y-m-d', strtotime($fecha))  . '.pdf');
    }
    public function reportePacienteCurrent(Request $request)
    {
        $id_atencion = $request->id_atencion;
        // $data = DB::table('ox_prescripciones AS pre')
        $resultado = PrescripcionDetalle::select(
            'ox_prescripciones.*',
            DB::raw("pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' ' + COALESCE(pac.PrimerNombre,'')+ ' '
                + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'') AS Paciente"),
            DB::raw(
                "
                CASE
                   WHEN ox_prescripciones.id_estado IN (1)
	                    THEN
		                (DATEDIFF(minute, CONVERT(datetime, CONCAT(ox_prescripciones.fecha_apertura,' ', CONVERT(varchar, ox_prescripciones.hora_apertura,108)), 120), GETDATE()))* (ox_prescripciones.cantidad / 1000)
                   ELSE
		                (DATEDIFF(minute, CONVERT(datetime, CONCAT(ox_prescripciones.fecha_apertura,' ', CONVERT(varchar, ox_prescripciones.hora_apertura,108)), 120),
			            CONVERT(datetime, CONCAT(ox_prescripciones.fecha_cierre,' ', CONVERT(varchar, ox_prescripciones.hora_cierre,108)), 120)))* (ox_prescripciones.cantidad / 1000)
                END AS total
                "
            ),
            'est.nombre as estado',
            DB::raw("pac.NroHistoriaClinica"),
        )
            ->join(DB::raw('SIGH.dbo.Pacientes AS pac'), 'ox_prescripciones.id_paciente', 'pac.IdPaciente')
            ->join('ox_prescripcion_estados AS est', 'ox_prescripciones.id_estado', 'est.id')
            ->whereRaw("ox_prescripciones.id_atencion = $id_atencion")
            ->orderByRaw("ox_prescripciones.fecha_apertura DESC,ox_prescripciones.hora_apertura DESC")
            ->get();
        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        $pdf = new MPDFClass(
            [
                'margin_top'   => 25,
                'margin_bottom' => 20,
                'margin_header'        => 5,
                'margin_footer'        => 5,
            ]
        );
        $title = "REPORTE CONSUMO OXIGENO DETALLADO DEL PACIENTE: " . $resultado[0]->Paciente;
        $pdf->loadHeaderView('pdf.oxigeno.headerWithoutTitle', compact('title'));
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $pdf->loadViewHeavy('pdf.oxigeno.prescripcionConsumoDetallado', compact('resultado'));
        //$pdf = PDF::loadView('pdf.hc.citasSolicitadas', compact('historias'));

        return $pdf->stream($id_atencion  . '.pdf');
    }
    public function reportePaciente(Request $request)
    {
        $id_atencion = $request->id_atencion;
        // $data = DB::table('ox_prescripciones AS pre')
        $prescripciones = PrescripcionDetalle::select(
            'ox_prescripciones.*',
            DB::raw("pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' ' + COALESCE(pac.PrimerNombre,'')+ ' '
                + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'') AS Paciente"),
            DB::raw(
                "
                CASE
                   WHEN ox_prescripciones.id_estado IN (1)
	                    THEN
		                (DATEDIFF(minute, CONVERT(datetime, CONCAT(ox_prescripciones.fecha_apertura,' ', CONVERT(varchar, ox_prescripciones.hora_apertura,108)), 120), GETDATE()))* (ox_prescripciones.cantidad / 1000)
                   ELSE
		                (DATEDIFF(minute, CONVERT(datetime, CONCAT(ox_prescripciones.fecha_apertura,' ', CONVERT(varchar, ox_prescripciones.hora_apertura,108)), 120),
			            CONVERT(datetime, CONCAT(ox_prescripciones.fecha_cierre,' ', CONVERT(varchar, ox_prescripciones.hora_cierre,108)), 120)))* (ox_prescripciones.cantidad / 1000)
                END AS total
                "
            ),
            'est.nombre as estado',
            DB::raw("pac.NroHistoriaClinica"),
        )
            ->join(DB::raw('SIGH.dbo.Pacientes AS pac'), 'ox_prescripciones.id_paciente', 'pac.IdPaciente')
            ->join('ox_prescripcion_estados AS est', 'ox_prescripciones.id_estado', 'est.id')
            ->whereRaw("ox_prescripciones.id_atencion = $id_atencion")
            ->orderByRaw("ox_prescripciones.fecha_apertura DESC,ox_prescripciones.hora_apertura DESC")
            ->get();
        $first_pres = null;
        $last_pres = null;
        if (count($prescripciones) > 1) {
            $first_pres = $prescripciones->last();
            $last_pres = $prescripciones->first();
        } else {
            $first_pres = $prescripciones->last();
            $last_pres = $prescripciones->last();
        }
        $fecha_cierre = null;
        if ($last_pres->id_estado == 1) {
            $fecha_cierre = Carbon::now()->toDateString();
        } else {
            $fecha_cierre = $last_pres->fecha_cierre;
        }
        $period = CarbonPeriod::create($first_pres->fecha_apertura, $fecha_cierre);
        $resultado = [];
        foreach ($period as $date) {
            $currents = DB::connection("sqlsrv")->select("EXEC Ox_ProduccionOxigenoPorFechaDetallado ?", [$date->format('Y-m-d')]);
            $currents = collect($currents);
            $currentsFiltrer = $currents->where('id_atencion', $id_atencion);
            foreach ($currentsFiltrer as $current) {
                $current->fecha = $date->format('d-m-Y');
                array_push($resultado, $current);
            }
        }
        $resultado = collect($resultado);
        $resultado = $this->addContenedoresByPrescripcion($resultado);
        $resultado = $resultado->groupBy('fecha');
        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        $pdf = new MPDFClass(
            [
                'margin_top'     => 25,
                'margin_bottom'  => 20,
                'margin_header'  => 5,
                'margin_footer'  => 5,
                "format"         => "A4",
                "orientation"    => "landscape"
            ]
        );
        $title = "REPORTE CONSUMO OXIGENO PACIENTE: " . $prescripciones[0]->Paciente . " N° CUENTA " . $id_atencion;
        $pdf->loadHeaderView('pdf.oxigeno.headerWithoutTitle', compact('title'));
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $pdf->loadViewHeavy('pdf.oxigeno.prescripcionAtencionDetallada', compact('resultado'));
        //$pdf = PDF::loadView('pdf.hc.citasSolicitadas', compact('historias'));
        Auditoria::Registrar(
            Auth::user()->IdEmpleado,
            'ox_prescripciones',
            'prescripcion_generar_reporte_paciente',
            0,
            'id_atencion: ' . $id_atencion
        );
        return $pdf->stream($id_atencion  . '.pdf');
    }


    private function replicarPrescripcion(PrescripcionDetalle $prescripcion)
    {
        $maxId     =  PrescripcionDetalle::max('id');
        DB::unprepared('SET IDENTITY_INSERT ox_prescripciones ON');
        $new_presc = $prescripcion->replicate()->fill([
            'id'              => (int) $maxId + 1,
            'fecha_last_cal'  => null,
            'hora_last_cal'   => null
        ]);

        $new_presc->save();
        DB::unprepared('SET IDENTITY_INSERT ox_prescripciones OFF');
        return $new_presc;
    }
    private function regConsumPorPrescripcion(PrescripcionDetalle $prescripcion, Contenedor $contenedor, Int $IdEmpleado, Float $consumo)
    {
        if (round($consumo, 3) > 0.5) {
            //echo round($consumo, 3) ." ". 0.5." - ";
            $colegiatura = str_replace(' ', '', $prescripcion->medico->Colegiatura);
            $requestConsumo = new Request([
                'movimiento' =>
                [
                    'id_tipo_movimiento' => 5,
                    'id_tipo_receta'     => 1,
                    'comprobante'        => null,
                    'receta'             => $prescripcion->receta,
                    'guia_sismed'        => null,
                    'guia_siga'          => null,
                    'id_contenedor'      => $contenedor->id,
                    'cantidad'           => $consumo,
                    'tipo_destino'       => 'INTERNO',
                    //SERVICIO ACTUAL
                    'id_servicio_actual' => 1281,
                    'fecha'              => null,
                    'hora'               => null,
                    'observacion'        => 'CONTROL PRODUCCIÓN N° CUENTA: ' . $prescripcion->id_atencion,
                    'id_tipo_propietario' => $contenedor->id_tipo_propietario,
                    'id_carta_garantia'  => null,
                    //UBICAION ACTUAL
                    'ubicacion_actual'   => null,
                    'n_iden_propietario' => $contenedor->n_iden_propietario,
                    'nom_propietario'    => $contenedor->nom_propietario,
                    'cod_cie10'          => 'U07.1',
                    'des_cie10'          => 'COVID-19, Virus Identificado',
                    'cmp_medico'         => strlen($colegiatura) > 0 ? $colegiatura : '0000',
                    'nom_medico'         => $prescripcion->medico->ApellidosNombres,
                    'registra_carta'     => false
                ],
                'IdEmpleado'             => $IdEmpleado,
                'id_tipo_movimiento'     => 5,
                'id_tipo_receta'         => 1,
                'comprobante'            => null,
                'receta'                 => $prescripcion->receta,
                'guia_sismed'            => null,
                'guia_siga'              => null,
                'id_contenedor'          => $contenedor->id,
                'cantidad'               => $consumo,
                'tipo_destino'       => 'INTERNO',
                //SERVICIO ACTUAL
                'id_servicio_actual' => 1281,
                'fecha'              => null,
                'hora'               => null,
                'observacion'        => 'CONTROL PRODUCCIÓN N° CUENTA: ' . $prescripcion->id_atencion,
                'id_tipo_propietario' => $contenedor->id_tipo_propietario,
                'id_carta_garantia'  => null,
                //UBICAION ACTUAL
                'ubicacion_actual'   => null,
                'n_iden_propietario' => $contenedor->n_iden_propietario,
                'nom_propietario'    => $contenedor->nom_propietario,
                'cod_cie10'          => 'U07.1',
                'des_cie10'          => 'COVID-19, Virus Identificado',
                'cmp_medico'         => strlen($colegiatura) > 0 ? $colegiatura : '0000',
                'nom_medico'         => $prescripcion->medico->ApellidosNombres,
                'registra_carta'     => false

            ]);
            $movController = new MovimientoController();
            $movController->storeConsumo($requestConsumo);
        }
    }
    private function regControlCalcPorPrescripcion(PrescripcionDetalle $prescripcion, Int $IdEmpleado, Float $consumo, Carbon $cierre, Int $lote)
    {
        $controlCalc = new PrescripcionControlCal();

        $controlCalc->id_atencion = $prescripcion->id_atencion;
        $controlCalc->id_empleado = $IdEmpleado;
        $controlCalc->id_prescripcion = $prescripcion->id;
        $controlCalc->cantidad_unidad = $this->convertirLitros($prescripcion->cantidad);
        $controlCalc->cantidad_total = $consumo;
        $controlCalc->lote = $lote;
        $controlCalc->fecha_inicial = $prescripcion->carbon_fecha_inicio->format('Y-m-d');
        $controlCalc->hora_inicial = $prescripcion->carbon_fecha_inicio->format('H:i:s');
        $controlCalc->fecha_final = $cierre->format('Y-m-d');
        $controlCalc->hora_final = $cierre->format('H:i:s');
        $controlCalc->fecha_calculo = Carbon::now()->format('d-m-Y H:i:s');
        $controlCalc->save();
    }
    private function calcCantidad(Float $cantidad, Carbon $apertura, Carbon $cierre)
    {
        //CALCULAR la diferencia de tiempo
        $timeDiff = ((int) $apertura->diffInMinutes($cierre));
        // CONVERTIMOS LITROS A METROS CUBICOS
        $cantidad = $this->convertirLitros($cantidad);
        // OPTENEMOS LA CANTIDAD CONSUMIDA EN UN RANGO DE FECHA EN METROS CUBICOS
        return $timeDiff * $cantidad;
    }
    /**
     * @param  Float  $cant
     * @return Float
     */
    public function convertirLitros(Float $cant)
    {
        return $cant / 1000;
    }
    /**
     * @param  Collection  prescripciones
     * @return Collection  prescripciones
     */
    public function addContenedoresByPrescripcion($prescripciones)
    {
        return $prescripciones->map(function ($item) {
            $item = (array)$item;
            $contenedores = DB::table('ox_contenedor')
                ->select('ox_contenedor.id', 'id_tipo_contenedor', 'disponibilidad', 'capacidad', 'serie', 'n_iden_propietario', 'tc.descripcion as tipo')
                ->join('ox_prescripcion_contenedor as pc', 'ox_contenedor.id', 'pc.id_ox_contenedor')
                ->join('ox_tipo_contenedor as tc', 'id_tipo_contenedor', 'tc.id')
                ->where([['pc.id_ox_prescripcion', '=', $item['id']]])
                ->get();
            $item['contenedores'] = $contenedores;
            $item = (object)$item;
            return $item;
        });
    }
    public function calcConsumoDiario()
    {
        $request = new Request([
            'id_empleado' => 738
        ]);
        $this->cerrarLote($request);
    }
}
