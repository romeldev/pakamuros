<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\General\Models\TareaProgramada;
use Modules\Common\Http\Controllers\GestionCamasController;

class GenerarCorteCamasCommand extends Command
{
    // taskId opcional para forzar una tarea específica; --dry-run para no escribir en BD
    protected $signature = 'camas:generar-corte {taskId?} {--dry-run}';
    protected $description = 'Genera un corte de estado de todas las camas del sistema (ejecuta tareas programadas asociadas)';

    public function handle()
    {   
        Log::info('Se empezará a EJECUTAR EL CORTE');
        $now = Carbon::now(config('app.timezone'));
        $this->info("[$now] Iniciando generación de corte de camas (comando).");

        // Seguridad: permitir deshabilitar tareas desde .env
        if (!filter_var(env('TASKS_ENABLED', true), FILTER_VALIDATE_BOOLEAN)) {
            $this->info('Ejecución de tasks deshabilitada por TASKS_ENABLED en .env');
            Log::info('Tasks disabled by TASKS_ENABLED env var.');
            return 0;
        }

        $dry = $this->option('dry-run');
        $taskId = $this->argument('taskId');

        // Determinar cómo se guarda la "Class" en la BD: nombre de clase completo o signature; consultamos ambas.
        $className = static::class;              // e.g. App\Console\Commands\GenerarCorteCamasCommand
        $commandName = $this->getName();         // e.g. camas:generar-corte

        // Obtener tareas desde DB
        if ($taskId) {
            $tasks = TareaProgramada::where('IdTareaProgramada', $taskId)->get();
        } else {
            $tasks = TareaProgramada::whereIn('Class', [$className, $commandName])->get();
        }

        if ($tasks->isEmpty()) {
            $this->info('No se encontraron tareas programadas para este comando.');
            return 0;
        }

        // Filtrar por tiempo (HH:MM) y día (1..7 ISO)
        $currentTime = $now->format('H:i'); // "16:00"
        $currentDayIso = $now->dayOfWeekIso;

        $tasksToRun = $tasks->filter(function ($task) use ($currentTime, $currentDayIso) {
            $timeDb = $task->TiempoEjecucion ? substr($task->TiempoEjecucion, 0, 5) : null;
            if ($timeDb !== $currentTime) return false;

            if (!$task->DiaEjecucion) return true; // sin día definido => ejecutar cualquier día
            return ((int)$task->DiaEjecucion) === (int)$currentDayIso;
        });

        if ($tasksToRun->isEmpty()) {
            $this->info("No hay tareas a ejecutar en este minuto ({$currentTime}).");
            return 0;
        }

        $controller = new GestionCamasController();

        foreach ($tasksToRun as $task) {
            $empleadoId = $task->IdEmpleado;
            $this->info("Ejecutando IdTareaProgramada={$task->IdTareaProgramada} para IdEmpleado={$empleadoId} (dry-run={$dry})");

            // construir request con user_id
            $request = new \Illuminate\Http\Request();
            $request->merge(['user_id' => $empleadoId]);

            try {
                if ($dry) {
                    // dry-run: si el controller tiene método DryRun, usarlo; si no, solo informar
                    if (method_exists($controller, 'generarCorteDryRun')) {
                        $resultado = $controller->generarCorteDryRun($request);
                        $this->info("DRY-RUN tarea {$task->IdTareaProgramada}: camas_count = " . ($resultado['count'] ?? 'n/a'));
                    } else {
                        $this->info("DRY-RUN: generarCorteDryRun no implementado. Tarea {$task->IdTareaProgramada} se habría ejecutado para empleado {$empleadoId}.");
                    }
                    // opcional: guardar que se dry-runeó (no lo hago por defecto)
                    continue;
                }

                // Ejecutar la acción principal (controlador manejará transacciones)
                $response = $controller->generarCorte($request);

                // extraer contenido de la respuesta (si es JsonResponse)
                $status = method_exists($response, 'getStatusCode') ? $response->getStatusCode() : null;
                $content = method_exists($response, 'getContent') ? $response->getContent() : json_encode($response);

                if ($status === 201) {
                    $this->info("Corte generado OK para empleado {$empleadoId} (tarea {$task->IdTareaProgramada}).");
                    Log::info("Corte de camas generado para tarea {$task->IdTareaProgramada} - empleado {$empleadoId}");
                    $task->Output = substr($content, 0, 2000);
                    $task->UltimaEjecucion = $now;
                    $task->save();

                    // crear detalle (si existe relación)
                    if (method_exists($task, 'detalles')) {
                        $task->detalles()->create(['Output' => $task->Output]);
                    }
                } else {
                    $this->error("Error al generar corte para tarea {$task->IdTareaProgramada}: {$content}");
                    Log::error("Error en GenerarCorte para tarea {$task->IdTareaProgramada}: {$content}");
                    $task->Output = 'ERROR: ' . substr($content, 0, 2000);
                    $task->save();
                    if (method_exists($task, 'detalles')) {
                        $task->detalles()->create(['Output' => $task->Output]);
                    }
                }
            } catch (\Throwable $e) {
                $this->error("Excepción en tarea {$task->IdTareaProgramada}: " . $e->getMessage());
                Log::error("Excepción en GenerarCorte: " . $e->getMessage(), ['exception' => $e]);
                $task->Output = 'EXCEPTION: ' . substr($e->getMessage(), 0, 2000);
                $task->save();
                if (method_exists($task, 'detalles')) {
                    $task->detalles()->create(['Output' => $task->Output]);
                }
            }
        }

        $this->info('Proceso finalizado.');
        return 0;
    }
}
