<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\CentroQuirurgico\Models\SignoVital;
use Illuminate\Support\Facades\Cache;

class DuplicarSignoVitalJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $idSignoVital;

    /**
     * Create a new job instance.
     */
    public function __construct($idSignoVital)
    {
        $this->idSignoVital = $idSignoVital;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        // Verificar si la duplicación sigue activa
        if (!Cache::get('duplicacion_activa_' . $this->idSignoVital)) {
            return; // Si se ha detenido, no hacer nada
        }
    
        // Obtener el último signo vital
        $signo = SignoVital::find($this->idSignoVital);
    
        if (!$signo) {
            return;
        }
    
        // Crear el nuevo signo vital duplicado
        $nuevoSigno = SignoVital::create([
            'IdAtencion' => $signo->IdAtencion,
            'Valor' => $signo->Valor,
            'FechaRegistro' => now(),
        ]);
    
        // Mantener la duplicación activa actualizando la caché
        Cache::put('duplicacion_activa_' . $this->idSignoVital, true, now()->addMinutes(5));
    
        // Volver a programar este Job en 1 minuto
        DuplicarSignoVitalJob::dispatch($nuevoSigno->IdSignoVital)->delay(now()->addMinute());
    }
}
