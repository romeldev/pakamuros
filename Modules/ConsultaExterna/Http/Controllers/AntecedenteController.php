<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Support\Facades\Auth;
use App\SIGH\Models\Common\CuentaAtencion;
use Modules\Facturacion\Models\CatalogoServicio;
use Modules\ConsultaExterna\Models\Antecedentes\DetalleAlergia;
use Modules\ConsultaExterna\Models\Antecedentes\DetalleFamiliar;
use Modules\ConsultaExterna\Models\Antecedentes\DetalleObstetrico;
use Modules\ConsultaExterna\Models\Antecedentes\DetallePatologico;
use Modules\ConsultaExterna\Models\Antecedentes\DetalleQuirurgico;
use Modules\ConsultaExterna\Http\Resources\AtencionFormatoResource;
use Modules\ConsultaExterna\Models\Antecedentes\DetalleGinecologico;
use Modules\ConsultaExterna\Models\Antecedentes\PacienteAntecedentes;
use Modules\ConsultaExterna\Http\Resources\Odonto\AntecedenteResource;
use Modules\ConsultaExterna\Http\Resources\Antecedentes\ServicioAntecedenteReosurce;

class AntecedenteController extends Controller
{
    public function index(Atencion $atencion, $formato) {}

    // public function registrarDetallePatologico(Request $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $antecedente = (new PacienteAntecedentes())->saveData($request);

    //         $antecedente->load([
    //             'detallePatologico',

    //         ]);
    //         // return new EvolucionInfoResource($antecedente);  
    //         DB::commit();
    //         return new AntecedenteResource($antecedente);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }

    // public function registrarDetallePatologico(Request $request)
    // {
    //     DB::beginTransaction();

    //     try {
    //         $antecedentes = new PacienteAntecedentes();
    //       //  $antecedentes->IdPacienteAntecedente = $request->IdPacienteAntecedente;
    //         $antecedentes->IdTipoAntecedente = $request->IdTipoAntecedente;
    //         $antecedentes->FechaCreacion = $request->FechaPatologica;
    //         $antecedentes->IdAtencion = $request->IdAtencion;
    //         $antecedentes->IdPaciente = $request->IdPaciente;
    //         $antecedentes->IdEmpleado = Auth::id();
    //         //$antecedentes->IdEmpleado = $request->IdEmpleado;
    //         $antecedentes->save();

    //         DB::commit();

    //         return response()->json($antecedentes, 201); // 201: creado exitosamente
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    // public function registrarDetallePatologico(Request $request)
    // {
    //     DB::beginTransaction();

    //     try {
    //         // Crear el antecedente
    //         $antecedente = new PacienteAntecedentes();
    //         $antecedente->IdTipoAntecedente = $request->IdTipoAntecedente;
    //         $antecedente->FechaCreacion = $request->FechaPatologica;
    //         $antecedente->IdAtencion = $request->IdAtencion;
    //         $antecedente->IdPaciente = $request->IdPaciente;
    //         $antecedente->IdEmpleado = Auth::id();
    //         $antecedente->save(); // después de esto, Laravel rellena $antecedente->IdPacienteAntecedente

    //         // Verifica que se ha generado correctamente
    //         if (!$antecedente->IdPacienteAntecedente) {
    //             throw new \Exception("No se generó el IdPacienteAntecedente");
    //         }

    //         // Insertar múltiples detalles
    //         foreach ($request->Detalles as $detalleData) {
    //             $detalle = new DetallePatologico();
    //             $detalle->IdPacienteAntecedente = $antecedente->IdPacienteAntecedente; // ← ahora es correcto
    //             $detalle->MedicacionActual = $detalleData['MedicacionActualPatologica'];
    //             $detalle->save();
    //         }

    //         DB::commit();

    //         return response()->json([
    //             'antecedente' => $antecedente,
    //             'detalles' => $antecedente->detallePatologico
    //         ], 201);
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    // public function registrarDetallePatologico(Request $request)
    // {
    //     DB::beginTransaction();

    //     try {
    //         // 1. Crear el antecedente
    //         $antecedentes = new PacienteAntecedentes();
    //         $antecedentes->IdTipoAntecedente = $request->IdTipoAntecedente;
    //         $antecedentes->FechaCreacion = $request->FechaPatologica;
    //         $antecedentes->IdAtencion = $request->IdAtencion;
    //         $antecedentes->IdPaciente = $request->IdPaciente;
    //         $antecedentes->IdEmpleado = Auth::id();
    //         $antecedentes->save();

    //         // 2. Crear el detalle relacionado con datos adicionales
    //         foreach ($request->Diagnosticos as $idDiagnostico) {
    //             $detalle = new DetallePatologico([
    //                 'IdPacienteAntecedente' => $antecedentes->IdPacienteAntecedente,
    //                 'IdPaciente'            => $antecedentes->IdPaciente,
    //                 'IdAtencion'            => $antecedentes->IdAtencion,
    //                 'IdEmpleado'            => Auth::id(),
    //                 'IdTipoAntecedente'     => $antecedentes->IdTipoAntecedente,
    //                 'IdDiagnostico'         => $idDiagnostico,
    //                 'MedicacionActual'      => $request->MedicacionActualPatologica,
    //                 // ...
    //             ]);
    //             $detalle->save();
    //         }


    //         DB::commit();

    //         return response()->json([
    //             'antecedente' => $antecedentes,
    //             'detalle' => $detalle
    //         ], 201);
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    public function registrarDetallePatologico(Request $request)
    {
        DB::beginTransaction();

        try {
            // 1. Crear el antecedente
            $antecedentes = new PacienteAntecedentes();
            $antecedentes->IdTipoAntecedente = $request->IdTipoAntecedente;
            $antecedentes->FechaCreacion = now();
            $antecedentes->IdAtencion = $request->IdAtencion;
            $antecedentes->IdPaciente = $request->IdPaciente;
            $antecedentes->IdEmpleado = Auth::id();
            $antecedentes->save();

            // 2. Guardar el detalle relacionado
            $detalle = new DetallePatologico();
            $detalle->IdPacienteAntecedente = $antecedentes->IdPacienteAntecedente;
            $detalle->MedicacionActual = $request->MedicacionActualPatologica;
            $detalle->IdEmpleado = Auth::id();
            $detalle->IdAtencion = $antecedentes->IdAtencion;
            $detalle->IdPaciente = $antecedentes->IdPaciente;
            $detalle->IdTipoAntecedente = $antecedentes->IdTipoAntecedente;
            $detalle->save(); // Primero se guarda
            // Ahora que tiene ID, se guardan los diagnósticos
            $detalle->saveDiagnosticos($request->Diagnosticos);
            DB::commit();
            return response()->json([
                'antecedente' => $antecedentes,
                'detalle' => $detalle
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function registrarDetalleFamiliar(Request $request)
    {
        DB::beginTransaction();

        try {
            // 1. Crear el antecedente
            $antecedentes = new PacienteAntecedentes();
            $antecedentes->IdTipoAntecedente = $request->IdTipoAntecedente;
            $antecedentes->FechaCreacion = now();
            $antecedentes->IdAtencion = $request->IdAtencion;
            $antecedentes->IdPaciente = $request->IdPaciente;
            $antecedentes->IdEmpleado = Auth::id();
            $antecedentes->save();

            // 2. Guardar el detalle relacionado
            $detalle = new DetalleFamiliar();
            $detalle->IdPacienteAntecedente = $antecedentes->IdPacienteAntecedente;
            $detalle->IdEmpleado = Auth::id();
            $detalle->IdAtencion = $antecedentes->IdAtencion;
            $detalle->IdPaciente = $antecedentes->IdPaciente;
            $detalle->IdTipoAntecedente = $antecedentes->IdTipoAntecedente;
            $detalle->IdTipoFamiliar = $request->IdTipoFamiliar;

            $detalle->save(); // Primero se guarda
            // Ahora que tiene ID, se guardan los diagnósticos
            $detalle->saveDiagnosticos($request->Diagnosticos);
            DB::commit();
            return response()->json([
                'antecedente' => $antecedentes,
                'detalle' => $detalle
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function registrarDetalleQuirurgico(Request $request)
    {
        DB::beginTransaction();

        try {
            // 1. Crear el antecedente
            $antecedentes = new PacienteAntecedentes();
            $antecedentes->IdTipoAntecedente = $request->IdTipoAntecedente;
            $antecedentes->FechaCreacion = now();
            $antecedentes->IdAtencion = $request->IdAtencion;
            $antecedentes->IdPaciente = $request->IdPaciente;
            $antecedentes->IdEmpleado = Auth::id();
            $antecedentes->save();

            // 2. Guardar el detalle relacionado
            $detalle = new DetalleQuirurgico();
            $detalle->IdPacienteAntecedente = $antecedentes->IdPacienteAntecedente;
            $detalle->FechaCreacion = $request->FechaQuirurgica;
            //  $detalle->MedicacionActual = $request->MedicacionActualPatologica;
            $detalle->IdEmpleado = Auth::id();
            $detalle->IdAtencion = $antecedentes->IdAtencion;
            $detalle->IdPaciente = $antecedentes->IdPaciente;
            $detalle->IdTipoAntecedente = $antecedentes->IdTipoAntecedente;

            $detalle->save(); // Primero se guarda
            // Ahora que tiene ID, se guardan los diagnósticos
            $detalle->saveDiagnosticos($request->Diagnosticos);
            $detalle->saveProcedimientos($request->Procedimientos);
            DB::commit();
            return response()->json([
                'antecedente' => $antecedentes,
                'detalle' => $detalle
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function registrarDetalleAlergia(Request $request)
    {
        DB::beginTransaction();

        try {
            // 1. Crear el antecedente
            $antecedentes = new PacienteAntecedentes();
            $antecedentes->IdTipoAntecedente = $request->IdTipoAntecedente;
            $antecedentes->FechaCreacion = now();
            $antecedentes->IdAtencion = $request->IdAtencion;
            $antecedentes->IdPaciente = $request->IdPaciente;
            $antecedentes->IdEmpleado = Auth::id();
            $antecedentes->save();

            // 2. Guardar el detalle relacionado
            $detalle = new DetalleAlergia();
            $detalle->IdPacienteAntecedente = $antecedentes->IdPacienteAntecedente;
            //$detalle->FechaCreacion = $request->FechaAlergia;
            $detalle->Descripcion = $request->DescripcionAlergia;
            $detalle->IdTipoAlergia = $request->IdTipoAlergia;
            $detalle->IdEmpleado = Auth::id();
            $detalle->IdAtencion = $antecedentes->IdAtencion;
            $detalle->IdPaciente = $antecedentes->IdPaciente;
            $detalle->IdTipoAntecedente = $antecedentes->IdTipoAntecedente;

            $detalle->save(); // Primero se guarda
            DB::commit();
            return response()->json([
                'antecedente' => $antecedentes,
                'detalle' => $detalle
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function registrarDetalleGinecologico(Request $request)
    {
        DB::beginTransaction();

        try {
            // 1. Crear el antecedente
            $antecedentes = new PacienteAntecedentes();
            $antecedentes->IdTipoAntecedente = $request->IdTipoAntecedente;
            $antecedentes->FechaCreacion = now();
            $antecedentes->IdAtencion = $request->IdAtencion;
            $antecedentes->IdPaciente = $request->IdPaciente;
            $antecedentes->IdEmpleado = Auth::id();
            $antecedentes->save();

            // 2. Guardar el detalle relacionado
            $detalle = new DetalleGinecologico();
            $detalle->IdPacienteAntecedente = $antecedentes->IdPacienteAntecedente;
            $detalle->MedicacionActual = $request->MedicacionActualGinecologica;
            $detalle->FechaCreacion = $request->FechaGinecologica;
            $detalle->IdEmpleado = Auth::id();
            $detalle->IdAtencion = $antecedentes->IdAtencion;
            $detalle->IdPaciente = $antecedentes->IdPaciente;
            $detalle->IdTipoAntecedente = $antecedentes->IdTipoAntecedente;
            $detalle->save(); // Primero se guarda
            // Ahora que tiene ID, se guardan los diagnósticos
            $detalle->saveDiagnosticos($request->Diagnosticos);
            DB::commit();
            return response()->json([
                'antecedente' => $antecedentes,
                'detalle' => $detalle
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function registrarDetalleObstetrico(Request $request)
    {
        DB::beginTransaction();

        try {
            // 1. Crear el antecedente
            $antecedentes = new PacienteAntecedentes();
            $antecedentes->IdTipoAntecedente = $request->IdTipoAntecedente;
            $antecedentes->FechaCreacion = now();
            $antecedentes->IdAtencion = $request->IdAtencion;
            $antecedentes->IdPaciente = $request->IdPaciente;
            $antecedentes->IdEmpleado = Auth::id();
            $antecedentes->save();

            // 2. Guardar el detalle relacionado
            $detalle = new DetalleObstetrico();
            $detalle->IdPacienteAntecedente = $antecedentes->IdPacienteAntecedente;
            $detalle->FUR = $request->FUR;
            $detalle->Gestaciones = $request->Gestaciones;
            $detalle->Parto = $request->Parto;
            $detalle->Preterminos = $request->Preterminos;
            $detalle->Abortos = $request->Abortos;
            $detalle->HijosVivos = $request->HijosVivos;
            $detalle->IdEmpleado = Auth::id();
            $detalle->IdAtencion = $antecedentes->IdAtencion;
            $detalle->IdPaciente = $antecedentes->IdPaciente;
            $detalle->IdTipoAntecedente = $antecedentes->IdTipoAntecedente;
            $detalle->save(); // Primero se guarda
            // Ahora que tiene ID, se guardan los diagnósticos
            DB::commit();
            return response()->json([
                'antecedente' => $antecedentes,
                'detalle' => $detalle
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function servicios(Request $request)
    {
        $data = CatalogoServicio::query()
            ->when($request->search, function ($q, $value) {
                $q->where('Nombre', 'like', "%{$value}%")
                    ->orWhere('Codigo', 'like', "%{$value}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return ServicioAntecedenteReosurce::collection($data);
    }
}
