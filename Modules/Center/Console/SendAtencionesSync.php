<?php

namespace Modules\Center\Console;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Modules\Center\Models\AtencionSync;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class SendAtencionesSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'center:send-atenciones-sync {--IdAtencion= : El ID de la atencion a enviar}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enviar las tramas de atenciones medicas a la central.';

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
        $IdAtencion = $this->option('IdAtencion');

        if(!$IdAtencion){
            $this->error('El ID de la atencion es requerido');
            return;
        }

        $atencionSync = AtencionSync::where('IdAtencion', $IdAtencion)->first();

        try {
            $res = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])
            ->post('http://pkcenter.test/api/repo/atenciones/registrar', $atencionSync->Payload);


            if ($res->successful()) {
                $this->info($res['data']);
            } elseif ($res->clientError()) {


                $atencionSync->status = $res->status();



                $this->handleError($res['errors']);
            } elseif ($res->serverError()) {
                $this->handleError($res['errors']);
            } 
        } catch (\Exception $e) {
            $this->handleError($e->getMessage());
        }
    }

    public function handleError($message)
    {
        $this->error($message);
        $this->fail(new \Exception($message));
    }
}
