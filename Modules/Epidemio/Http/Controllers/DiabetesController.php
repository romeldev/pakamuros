<?php

namespace Modules\Epidemio\Http\Controllers;

use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Validation\ValidationException;
use Modules\Epidemio\Events\SaveDiabetesEvent;
use Modules\Epidemio\Http\Requests\Diabetes\CaptacionRequest;
use Modules\Epidemio\Http\Requests\Diabetes\ComorbilidadRequest;
use Modules\Epidemio\Http\Requests\Diabetes\ComplicacionRequest;
use Modules\Epidemio\Http\Requests\Diabetes\DatosAdicionalesRequest;
use Modules\Epidemio\Http\Requests\Diabetes\LaboratorioRequest;
use Modules\Epidemio\Http\Requests\Diabetes\SeguimientoRequest;
use Modules\Epidemio\Http\Requests\Diabetes\TratamientoRequest;
use Modules\Epidemio\Http\Resources\Diabetes\AtencionShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\CaptacionShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\ComorbilidadShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\ComplicacionShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\DatosAdicionalesShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\DiabetesListResource;
use Modules\Epidemio\Http\Resources\Diabetes\DiabetesShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\LaboratorioShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\SeguimientoShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\TratamientoShowResource;
use Modules\Epidemio\Models\Diabetes\Seguimiento;
use Modules\Epidemio\Models\EpiCuentaAtencion;
use Illuminate\Http\Request;

class DiabetesController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);
        return DiabetesListResource::collection($records);
    }

    public function show(Seguimiento $diabetes)
    {
        $diabetes->load([
            'Atencion.Cuenta.Estado',
            'Captacion',
            'Laboratorio',
            'Comorbilidad',
            'Complicacion',
            'Tratamiento',
        ]);

        return response()->json(DiabetesShowResource::make($diabetes));
    }

    public function atencion(EpiCuentaAtencion $cuenta)
    {
        if ($cuenta->SeguimientoDiabetes->IdSeguimiento) {
            throw ValidationException::withMessages([
                'IdCuentaAtencion' => ['Esta cuenta ya tiene un seguimiento registrado'],
            ]);
        } else {
            $cuenta->load([
                'Atencion.RecetasServ',
                'Atencion.AtencionCe',
                'Atencion.MedicoIngreso.Empleado',
                'EpiPaciente.CePorDiabetes12Meses',
                'EpiPaciente.HospPorDiabetes12Meses',
            ]);

            return response()->json(AtencionShowResource::make($cuenta));
        }
    }

    public function destroy(Seguimiento $diabetes)
    {
        if ($diabetes->Enviado) {
            throw new \Exception('No se puede eliminar un registro enviado');
        }
        $event = new SaveDiabetesEvent($diabetes, 'D');
        $diabetes->Captacion->delete();
        $diabetes->Laboratorio->delete();
        $diabetes->Comorbilidad->delete();
        $diabetes->Complicacion->delete();
        $diabetes->Tratamiento->delete();
        $diabetes->DatosAdicionales->delete();
        $diabetes->delete();

        event($event);
        return response()->json(['message' => 'Registro eliminado']);
    }

    public function getData($request)
    {
        $query = Seguimiento::with([
            'Captacion',
            'Laboratorio',
            'Comorbilidad',
            'Complicacion',
            'Tratamiento',
            'Paciente',
            'DatosAdicionales.medicoCompleto' // Cargar la relación con el empleado
        ]);

        isset($request->fechaInicio) && $query->whereDate('created_at', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('created_at', '<=', $request->fechaFin);
            // Filtro dinámico basado en el campo 'BuscarPor' y el texto 'BuscarTexto'
    if ($request->filled('BuscarPor') && $request->filled('BuscarTexto')) {
        $buscarPor = $request->BuscarPor;
        $buscarTexto = $request->BuscarTexto;

        switch ($buscarPor) {
            case 'NroCuenta':
                $query->where('IdCuentaAtencion', 'like', "%$buscarTexto%");
                break;

            case 'NumeroHistoria':
                $query->whereHas('Paciente', function ($q) use ($buscarTexto) {
                    $q->where('NroHistoriaClinica', 'like', "%$buscarTexto%");
                });
                break;

            case 'NumeroArchivo':
                $query->whereHas('Paciente', function ($q) use ($buscarTexto) {
                    $q->where('NroDocumento', 'like', "%$buscarTexto%");
                });
                break;

            case 'Paciente':
                $buscarTexto = str_replace(' ', '', $buscarTexto);
                $query->whereHas('Paciente', function ($q) use ($buscarTexto) {
                    $q->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre) LIKE ?", ["%$buscarTexto%"]);
                });
                break;

            default:
                // Si no coincide con ninguna opción, no se aplica filtro
                break;
        }
    }
        // Filtro por Paciente (buscar en los apellidos y nombres)
        if ($request->filled('Medico')) {
            $medicoId = $request->Medico;  // Aquí 'Medico' es solo el ID del empleado

            // Hacemos la comparación directamente en la tabla 'Medicos' (no pasando por la relación empleado)
            $query->whereHas('DatosAdicionales.medicoCompleto', function ($q) use ($medicoId) {
                $q->where('IdEmpleado', $medicoId);  // Aquí comparamos directamente el campo 'IdEmpleado' de la tabla 'Medicos'
            });
        }


        if ($request->filled('EsControl')) {
            $esControl = $request->EsControl === 'CONTROL' ? 1 : 0;
            $query->where('EsControl', $esControl);
        }
        $query->orderBy('created_at', 'desc');

        return $query;
    }

    public function seguimiento(SeguimientoRequest $request, EpiCuentaAtencion $cuenta)
    {
        $request->merge(['IdCuentaAtencion' => $cuenta->IdCuentaAtencion]);
        $record = $cuenta->seguimientoDiabetes->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(SeguimientoShowResource::make($record));
    }

    public function captacion(CaptacionRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->captacion->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(CaptacionShowResource::make($record));
    }

    public function laboratorio(LaboratorioRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->laboratorio->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(LaboratorioShowResource::make($record));
    }

    public function comorbilidad(ComorbilidadRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->comorbilidad->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(ComorbilidadShowResource::make($record));
    }

    public function complicacion(ComplicacionRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->complicacion->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(ComplicacionShowResource::make($record));
    }

    public function tratamiento(TratamientoRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->tratamiento->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(TratamientoShowResource::make($record));
    }

    public function datosAdicionales(DatosAdicionalesRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->datosAdicionales->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(DatosAdicionalesShowResource::make($record));
    }

    public function send(EpiCuentaAtencion $cuenta)
    {
        // return $cuenta->seguimientoDiabetes->send();
        $record = $cuenta->seguimientoDiabetes->send();
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(DiabetesListResource::make($record));
    }
}
