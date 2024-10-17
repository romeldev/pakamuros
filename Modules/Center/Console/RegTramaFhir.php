<?php

namespace Modules\Center\Console;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Console\Command;
use Modules\Center\Events\AtencionFinalizada;

class RegTramaFhir extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'center:reg-trama-fhir {--TipoServicio=1 : El ID del tipo de servicio} {--Servicio= : El ID del servicio especifico} {--Cuenta= : El numero de la cuenta de atencion} {--Year= : El año del las atenciones}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Registra las tramas FHIR de las atenciones finalizadas para envio al repositorio central';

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
        ini_set('memory_limit', '-1');

        $IdTipoServicio = $this->option('TipoServicio');

        $IdServicio = $this->option('Servicio');
        
        $IdCuenta = $this->option('Cuenta');

        $Year = $this->option('Year');

        if($IdTipoServicio!=1){
            $this->error('La generacion de tramas para el tipo de servicio '.$IdTipoServicio.' no esta disponible');
            return;
        }

        $query = Atencion::where('IdTipoServicio', $IdTipoServicio)
            ->where('IdEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->when($IdServicio, function($q, $value){
                return $q->where('IdServicioIngreso', $value);
            })
            ->when($IdCuenta, function($q, $value){
                return $q->where('IdCuentaAtencion', $value);
            })
            ->whereNotNull('FechaEgreso')
            ->has('AtencionDiagnosticos')
            ->doesntHave('TramaFhir')
            ->when($Year, function($q, $value){
                return $q->whereYear('FechaIngreso', $value);
            })
            // ->whereYear('FechaIngreso', '2024')
            // ->whereMonth('FechaIngreso', '1')
            // ->where('IdAtencion', 684475)
            ;

        
        $atenciones = $query->get();

        dd($atenciones->count());


        $counter = 0;
        foreach($atenciones as $atencion)
        {
            // dd($atencion->IdAtencion);
            $counter++;
            event(new AtencionFinalizada($atencion));
            $message = $counter.'. Atencion: '.$atencion->IdAtencion.' finalizada!';
            consoleWrite('success', $message);
        }
    }
}
