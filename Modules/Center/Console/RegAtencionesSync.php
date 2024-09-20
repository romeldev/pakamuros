<?php

namespace Modules\Center\Console;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Console\Command;
use Modules\Center\Models\AtencionSync;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class RegAtencionesSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'center:reg-atenciones-sync {--TipoServicio=1 : El ID del tipo de servicio} {--Servicio=0 : El ID del servicio especifico}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Registra por primera vez la sincronizacion de la atenciones.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $IdTipoServicio = $this->option('TipoServicio');

        $IdServicio = $this->option('Servicio');

        if($IdTipoServicio!=1){
            $this->error('La generacion de tramas para el tipo de servicio '.$IdTipoServicio.' no esta disponible');
            return;
        }

        $query = Atencion::where('IdTipoServicio', $IdTipoServicio)
            ->where('IdEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->when($IdServicio, function($q, $IdServicio){
                return $q->where('IdServicioIngreso', $IdServicio);
            })
            ->whereNotNull('FechaEgreso')
            ->has('AtencionDiagnosticos')
            ->has('AtencionSync', '<', 1)
            ->whereYear('FechaIngreso', '2024')
            // ->where('IdAtencion', 684475)
            ;

        // dd('cantidad: '.$query->count());

        // 65066

        $counter = 0;
        $query->chunk(100, function($atenciones) use(&$counter){
            foreach($atenciones as $atencion)
            {
                $counter++;
                AtencionSync::register($atencion->IdAtencion);
                $this->info($counter.'. ATE-'.$atencion->IdAtencion.' registrada');
            }
        });
    }
}
