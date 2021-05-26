<?php

namespace App\Http\Controllers\Oxigeno;

use App\Http\Controllers\Controller;
use App\Http\Requests\Oxigeno\PrescripcionRequest;
use App\Models\Oxigeno\Contenedor;
use App\Models\Oxigeno\Prescripcion;
use App\Models\Oxigeno\Produccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescripcionController extends Controller
{
    const nElementosPagina = 10;
    public function index(Request $request)
    {
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $condicional = "";
        // $data = DB::table('ox_prescripciones AS pre')
        $data = Prescripcion::select(
            'ox_prescripciones.id_atencion',
            'ox_prescripciones.lote',
            'ox_prescripciones.cantidad',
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
    public function Registrar(Request $request)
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
            ]);
            //Habilito la inserción de primary key
            DB::unprepared('SET IDENTITY_INSERT ox_prescripciones ON');
            Prescripcion::create($request->all());
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Creado con exito'];
    }

    public function cerrarLote(Request $request)
    {
        DB::beginTransaction();
        try {
            Prescripcion::max('lote');
            $dt = \Illuminate\Support\Carbon::now();
            $date = $dt->format('Y-m-d');
            $time = $dt->format('H:i');
            $id_emp = $request->id_empleado;
            $nroLotePro = (int) Produccion::max('lote');
            $nroLotePres = (int) Prescripcion::max('lote');
            $maxNroLote = $nroLotePro > $nroLotePres ? $nroLotePro + 1 : $nroLotePres + 1;
            //LISTO A LAS PRESCRIPCIONES SIN LOTE
            $prescripciones = Prescripcion::where([["lote", "=", NULL]])->get();
            $cantidadTotal = $prescripciones->sum('cantidad');
            // OPTENGO EL CONTENEDOR RED
            $contenedor = Contenedor::find(1);
            //REGISTRAR MOVIMIENTO DE INGRESO
            $requestMovimiento = new Request([
                'IdEmpleado' => $request->id_empleado,
                'movimiento' =>
                [
                    'id_tipo_movimiento' => 4,
                    'guia_produccion' => $maxNroLote,
                    'id_contenedor' => 1,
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
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Operación realizada con exito'];
    }
}
