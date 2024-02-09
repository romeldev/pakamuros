<?php

namespace Modules\Laboratorio\Jobs;

use App\Events\Laboratorio\OrdenEvent;
use App\Models\Auditoria;
use App\Models\Examen;
use App\Models\OrdenLaboratorio;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Http\Resources\v1\OrdenListResources;
use Modules\Laboratorio\Models\v1\Orden;

class AudDelOrdenLabJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    private OrdenLaboratorio $orden_lab;
    private int $empleado_id;
    private int $orden_id;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(OrdenLaboratorio $orden_lab,int $empleado_id, int $orden_id)
    {
        $this->orden_lab = $orden_lab;
        $this->empleado_id = $empleado_id;
        $this->orden_id = $orden_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $id = $this->orden_id;
        $ordenTmp = Orden::find($id);
        $identificador = $ordenTmp->interLabCabecera->identificador;
        $ordenTmp->revertirReceta();

        $ordenTmp = OrdenListResources::make($ordenTmp)->resolve();
        $sinAgrupar = Examen::where('IdOrdenLaboratorio', $id)->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
            $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
        }])->withCount('pruebas')
            ->orderBy('pruebas_count', 'asc')
            ->get();
        $examenes = $sinAgrupar->groupBy('areaLaboratorio.Nombre');

        $examenes = Examen::generateToAuditoriaFromCache($examenes);

        $js_detalles = json_encode(['orden' => $this->orden_lab->toArray(), 'examenes' => $examenes]);
        Auditoria::Registrar($this->empleado_id, 'OrdenesLaboratorio', 'Eliminar-job', $id, $js_detalles);
        DB::delete("delete from Pruebas where IdExamen in (select IdExamen from Examenes WHERE IdOrdenLaboratorio = '$id')");
        DB::delete("delete from Examenes WHERE child = 1 and IdOrdenLaboratorio = '$id'");
        DB::delete("delete from Examenes WHERE child = 0 and IdOrdenLaboratorio = '$id'");
        DB::delete("delete from InterLabDetalle WHERE identificador = '$identificador'");
        DB::delete("delete from InterLabCabecera WHERE num_orden = '$id'");
        DB::delete("delete from OrdenesLaboratorio WHERE IdOrdenLaboratorio = '$id'");
        Cache::forget('OL.ExamenesPorIdOL.' . $id);
        event(new OrdenEvent($id, "Eliminar", $this->empleado_id, true, $ordenTmp));
    }
}
