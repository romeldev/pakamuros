<?php

namespace Modules\Laboratorio\Jobs;

use App\Models\Auditoria;
use App\Models\Examen;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class AudDelExamJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private array $examen;
    private int $examen_id;
    private int $empleado_id;
    private bool $is_parent;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $examen, int $examen_id, int $empleado_id, bool $is_parent = false)
    {
        $this->examen = $examen;
        $this->examen_id = $examen_id;
        $this->empleado_id = $empleado_id;
        $this->is_parent = $is_parent;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $examenReg_temp = Examen::generateToAuditoriaExamen($this->examen);
        Auditoria::Registrar($this->empleado_id, 'Examenes', 'Eliminar-job', $this->examen_id, json_encode($examenReg_temp));
    }
}
