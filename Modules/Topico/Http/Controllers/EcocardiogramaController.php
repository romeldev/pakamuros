<?php

namespace Modules\Topico\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Topico\Http\Requests\EcocardiogramaTopicoRequest;
use Modules\Topico\Http\Resources\EcocardiogramaTopicoResource;
use Modules\Topico\Models\EcocardiogramaTopico;

class EcocardiogramaController extends Controller
{
    public function index(Request $request)
    {
        $query = EcocardiogramaTopico::with([
         'atencionEco.recetas.detalles.producto']);
        $query->when($request->FechaRegistro, function ($query) use ($request) {
            return $query->whereDate('FechaRegistro', $request->FechaRegistro);
        });

        $query->when($request->IdServicio, function ($query) use ($request) {
            return $query->whereHas('atencionEco', function($q) use ($request) {
                $q->where('IdServicioIngreso', $request->IdServicio);
            });
        });

        $query->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->where('IdAtencion', $request->BuscarTexto);
        });

        $query->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroDocumento', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'NroHistoriaClinica' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroHistoriaClinica', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        });
        $data = $query
            // ->orderBy('FechaRegistro', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return EcocardiogramaTopicoResource::collection($data);
    }


    public function store(EcocardiogramaTopicoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Crear el Ecocardiograma
            $ecocardiograma = (new EcocardiogramaTopico())->saveData($request);
            
            // Guardar las partes relacionadas
            if ($request->has('PartesCorazon')) {
                foreach ($request->PartesCorazon as $parte) {
                    $ecocardiograma->partesCorazon()->create([
                        'IdEcocardiograma' => $ecocardiograma->IdEcocardiograma, // FK automática
                        'Zona' => $parte['Zona'],              // ej: "ventriculo-izquierdo"
                        'Nombre' => $parte['Nombre'],        // ej: "Ventrículo Izquierdo"
                        'Comentario' => $parte['Comentario'],    // ej: "Normal"
                        'Numero' => $parte['Numero'],        // ej: "6"
                    ]);
                }
            }
            // $a = Auditoria::Agregar(
            //     auth()->id(),                   // ID usuario
            //     Auditoria::AGREGAR,             // Acción (AGREGAR)
            //     $ecocardiograma->IdEcocardiograma,       // ID registro afectado
            //     $ecocardiograma->getTable(),        // Tabla (ej: "EcocardiogramaTopico")
            //     deviceName(),                  // Dispositivo
            //     $ecocardiograma->toArray()          // Datos completos
            // );

            DB::connection('sigh')->commit();
            return new EcocardiogramaTopicoResource($ecocardiograma);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json(['error' => 'Error al crear el Ecocardiograma', 'message' => $e->getMessage()], 500);
        }
    }


    public function update(EcocardiogramaTopicoRequest $request, EcocardiogramaTopico $ecocardiograma)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Actualizar solo los campos permitidos
            $ecocardiograma->saveData($request);

            if ($request->has('PartesCorazon')) {
                // Eliminar todas las partes existentes
                $ecocardiograma->partesCorazon()->delete();
                
                // Crear las nuevas partes
                foreach ($request->PartesCorazon as $parte) {
                    $ecocardiograma->partesCorazon()->create([
                        'Zona' => $parte['Zona'],
                        'Nombre' => $parte['Nombre'],
                        'Comentario' => $parte['Comentario'],
                        'Numero' => $parte['Numero']
                    ]);
                }
            } else {
                // Si no vienen partes, eliminar todas las existentes
                $ecocardiograma->partesCorazon()->delete();
            }
            $ecocardiograma->load('partesCorazon');
            // $a = Auditoria::Agregar(
            //     auth()->id(),                   // ID usuario
            //     Auditoria::MODIFICAR,             // Acción (Modificar)
            //     $ecocardiograma->IdEcocardiograma,       // ID registro afectado
            //     $ecocardiograma->getTable(),        // Tabla (ej: "EcocardiogramaTopico")
            //     deviceName(),                  // Dispositivo
            //     $ecocardiograma->toArray()          // Datos completos
            // );

            DB::connection('sigh')->commit();

            // Devolver la respuesta con el objeto actualizado
            return response()->json([
                'message' => 'Ecocardiograma actualizada con éxito',
                'data' => new EcocardiogramaTopicoResource($ecocardiograma), // Usar el recurso para transformar el objeto
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json(['error' => 'Error al actualizar el Ecocardiograma', 'message' => $e->getMessage()], 500);
        }
    }

    public function show(EcocardiogramaTopico $ecocardiograma)
    {
        return new EcocardiogramaTopicoResource($ecocardiograma);
    }

    public function destroy(EcocardiogramaTopico $ecocardiograma)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $ecocardiograma->partesCorazon()->delete();
            // Eliminar el Ecocardiograma
             $ecocardiograma->delete();
            // $a = Auditoria::Agregar(
            //     auth()->id(),                   // ID usuario
            //     Auditoria::ELIMINAR,             // Acción (Modificar)
            //     $ecocardiograma->IdEcocardiograma,       // ID registro afectado
            //     $ecocardiograma->getTable(),        // Tabla (ej: "EcocardiogramaTopico")
            //     deviceName(),                  // Dispositivo
            //     $ecocardiograma->toArray()          // Datos completos
            // );
            DB::connection('sigh')->commit();

            // Devolver una respuesta de éxito
            return response()->json([
                'message' => 'Ecocardiograma eliminada con éxito',
                'deleted_id' => $ecocardiograma->IdEcocardiograma
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'error' => 'Error al eliminar el Ecocardiograma',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
        public function generarPdf(EcocardiogramaTopico $ecocardiograma, Request $request)
    {
        // Obtener los datos de la escala con sus relaciones
        $ecocardiograma = $ecocardiograma->load([
            // 'escalaDetalles.camposDetalle.valorCampo', 
            // 'escalaDetalles.subescala',
            // 'escalaDetalles.subescala.rangos' // Cargar los rangos asociados a la subescala
        ]);
    
        // Renderizar la vista dinámica
        $view = view('topico::reports.ecocardiograma', compact('ecocardiograma'))->render();
    
        // Si el formato es HTML, devolver la vista
        if ($request->format == 'html') return $view;
    
        // Generar el PDF
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '20mm');
        $pdf->setOption('footer-left', $ecocardiograma->atencionEco->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
    
        return $pdf->inline();
    }

}
