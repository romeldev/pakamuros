<?php

namespace Modules\Center\Console;

use Illuminate\Console\Command;
use Modules\Center\Services\PkcService;

class UpdateTokenPkc extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'center:update-token-pkc {--force : forzar la actualizacion del token incluso si aun no a expirado}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualiza el token de acceso al servicio PKC';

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
        $force = $this->option('force');

        $service = new PkcService();
        $service->loadConfig();

        // verificar si tiene credenciales de cliente configuradas
        if($service->getOauthClient() === null) {
            $this->error('No se han configurado las credenciales de cliente OAUTH');
            return;
        }

        // actualizar token si se fuerza o si ya ha expirado
        $update = $force || !$service->tokenIsValid();

        if($update) {
            $res = $service->fetchToken();

            if($res->status) {
                $this->info($res->message);
            }else {
                $this->error($res->message);
            }
        }else{
            $this->info('No es necesario actualizar el token');
        }
    }
}
