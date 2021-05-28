<?php

namespace App\Http\Controllers\Oxigeno;

use App\Http\Controllers\Controller;
use App\Http\Requests\Oxigeno\PrescripcionRequest;
use App\Models\Oxigeno\Contenedor;
use App\Models\Oxigeno\Prescripcion;
use App\Models\Oxigeno\Produccion;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PrescripcionController extends Controller
{
    const nElementosPagina = 10;
    public function index(Request $request)
    {
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        // $data = DB::table('ox_prescripciones AS pre')
        $data = Prescripcion::select(
            'ox_prescripciones.id',
            'ox_prescripciones.id_atencion',
            'ox_prescripciones.id_empleado_prescribe',
            'ox_prescripciones.lote',
            'ox_prescripciones.cantidad',
            'ox_prescripciones.receta',
            'ox_prescripciones.fecha_apertura',
            'ox_prescripciones.hora_apertura',
            'ox_prescripciones.fecha_cierre',
            'ox_prescripciones.hora_cierre',
            'ox_prescripciones.estado',
            DB::raw("pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' ' + COALESCE(pac.PrimerNombre,'')+ ' '
                + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'') AS Paciente"),
        )
            ->join(DB::raw('SIGH.dbo.Pacientes AS pac'), 'ox_prescripciones.id_paciente', 'pac.IdPaciente')
            ->orderByRaw("ox_prescripciones.fecha_apertura DESC,ox_prescripciones.hora_apertura DESC")
            ->paginate($pageSize);
        return ['status' => 200, 'resultado' => $data];
    }
    public function prescriptoresSelect()
    {
        $data = DB::connection('sqlsrv_sigh')->table('Empleados AS emp')
            ->select('emp.IdEmpleado', DB::raw("emp.ApellidoPaterno + ' ' + emp.ApellidoMaterno + ' ' + COALESCE(emp.Nombres,'') AS ApellidosNombres"),)
            ->join('EmpleadosCargos AS emp_car', 'emp.IdEmpleado', 'emp_car.idEmpleado')
            ->where([['emp.esActivo', '=', 1], ['emp_car.idCargo', '=', 2]])
            ->get();
        return ['status' => 200, 'resultados' => $data];
    }
    public function Registrar(Request $request)
    {
        $this->validate($request, PrescripcionRequest::rulesStore(), [], PrescripcionRequest::attributesPrescripcion());
        DB::beginTransaction();
        $maxId =  Prescripcion::max('id');
        $request->request->remove('id_empleado_cierre');
        $request->request->remove('fecha_cierre');
        $request->request->remove('hora_cierre');
        $request->request->remove('lote');
        try {
            $request->merge([
                'id' => (int) $maxId + 1,
                'receta' => (int) $maxId + 1,
            ]);
            //Habilito la inserción de primary key
            DB::unprepared('SET IDENTITY_INSERT ox_prescripciones ON');
            Prescripcion::create($request->all());
            DB::unprepared('SET IDENTITY_INSERT ox_prescripciones OFF');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Creado con exito'];
    }

    public function actualizar(Request $request)
    {
        $this->validate($request, PrescripcionRequest::rules(), PrescripcionRequest::message());
        DB::beginTransaction();
        $maxId =  Prescripcion::max('id');
        $request->request->remove('id_empleado_cierre');
        $request->request->remove('fecha_cierre');
        $request->request->remove('hora_cierre');
        $request->request->remove('lote');
        try {
            $request->merge([
                'id' => (int) $maxId + 1,
                'receta' => (int) $maxId + 1,
            ]);
            //Habilito la inserción de primary key
            DB::unprepared('SET IDENTITY_INSERT ox_prescripciones ON');
            Prescripcion::create($request->all());
            DB::unprepared('SET IDENTITY_INSERT ox_prescripciones OFF');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Actualizado con exito'];
    }

    public function cerrarLote(Request $request)
    {
        DB::beginTransaction();
        try {
            Prescripcion::max('lote');
            $dt = Carbon::now();
            $date = $dt->format('Y-m-d');
            $time = $dt->format('H:i:s');
            $id_emp = $request->id_empleado;
            $nroLotePro = (int) Produccion::max('lote');
            $nroLotePres = (int) Prescripcion::max('lote');
            $maxNroLote = $nroLotePro > $nroLotePres ? $nroLotePro + 1 : $nroLotePres + 1;
            //LISTO A LAS PRESCRIPCIONES SIN LOTE
            $prescripciones = Prescripcion::where([["lote", "=", NULL]])->get();
            $cantidadTotal = 0;
            foreach ($prescripciones as $key => $presc) {
                $cantidadTotal = $cantidadTotal + $this->calcCantidad($presc->cantidad, $presc->carbon_apertura, Carbon::now());
            }
            // OPTENGO EL CONTENEDOR RED
            $contenedor = Contenedor::find(1);
            //REGISTRAR MOVIMIENTO DE INGRESO
            $requestMovimiento = new Request([
                'IdEmpleado' => $id_emp,
                'movimiento' =>
                [
                    'id_tipo_movimiento' => 4,
                    'guia_produccion' => $maxNroLote,
                    'id_contenedor' => $contenedor->id,
                    'cantidad' => $cantidadTotal,
                    'saldo' => $cantidadTotal,
                    'mover_origen' => true,
                    'id_tipo_propietario' => $contenedor->id_tipo_propietario,
                    'n_iden_propietario' => $contenedor->n_iden_propietario,
                    'nom_propietario' => $contenedor->nom_propietario,
                ]
            ]);

            $movController = new MovimientoController();
            $movController->storeIngreso($requestMovimiento);
            //
            DB::table('ox_prescripciones')
                ->where("lote", "=", NULL)
                ->update([
                    'lote'               => $maxNroLote,
                    'id_empleado_cierre' => $id_emp,
                    'fecha_cierre'       => $date,
                    'hora_cierre'        => $time,
                    'estado'             => 'Cerrado'
                ]);
            foreach ($prescripciones as $key => $presc) {
                $this->replicarPrescripcion($presc);
                $this->registrarConsumo($presc, $contenedor, $id_emp);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Operación realizada con exito'];
    }
    private function replicarPrescripcion(Prescripcion $prescripcion)
    {
        $maxId =  Prescripcion::max('id');
        $dt = Carbon::now();
        $date = $dt->format('Y-m-d');
        $time = $dt->format('H:i:s');
        DB::unprepared('SET IDENTITY_INSERT ox_prescripciones ON');
        $new_presc = $prescripcion->replicate()->fill([
            'id'              => (int) $maxId + 1,
            'fecha_apertura'  => $date,
            'hora_apertura'   => $time
        ]);

        $new_presc->save();
        DB::unprepared('SET IDENTITY_INSERT ox_prescripciones OFF');
        return $new_presc;
    }
    private function registrarConsumo(Prescripcion $prescripcion, Contenedor $contenedor, Int $IdEmpleado)
    {
        $consumo = $this->calcCantidad($prescripcion->cantidad, $prescripcion->carbon_apertura, Carbon::now());
        if ($consumo > 0) {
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
                    'cmp_medico'         => $prescripcion->medico->Colegiatura,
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
                'cmp_medico'         => $prescripcion->medico->Colegiatura,
                'nom_medico'         => $prescripcion->medico->ApellidosNombres,
                'registra_carta'     => false

            ]);
            $movController = new MovimientoController();
            $movController->storeConsumo($requestConsumo);
        }
    }
    private function calcCantidad(Float $cantidad, Carbon $apertura, Carbon $cierre)
    {
        $hours = ((int) $apertura->diffInMinutes($cierre)) / 60;
        return $hours * $cantidad;
    }
}
