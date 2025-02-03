<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class UpdateController extends Controller
{
    public function version()
    {
        $id = new Process(['git', 'describe', '--tags']);
        $id->run();
        $res_id = $id->getOutput();
        return json_encode($res_id);
    }     
    
    public function branch()
    {
        $process = new Process(['git', 'rev-parse', '--abbrev-ref', 'HEAD']);
        $process->run();
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        $output = $process->getOutput();
        return json_encode($output);
    }
    public function pull($branch)
    {
        $chown = new Process(['chown', '-R', 'ssh/']);
        $chown->run();

        $checkout = new Process(['git', 'checkout', '.']);
        $checkout->run();

        $process = new Process(['git', 'pull', 'origin', $branch]);
        $process->run();
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        $output = $process->getOutput();

        $fetch = new Process(['git', 'fetch']);
        $fetch->run();

        auditStore('gitlab', 'ACTUALIZACION',0);

        return json_encode($output);
    }

    public function artisanMigrate()
    {
        $output = Artisan::call('migrate');
        return json_encode($output);
    }

    public function artisanTenancyMigrate()
    {
        $output = Artisan::call('tenancy:migrate');
        return json_encode($output);
    }

    public function artisanClear()
    {
        $configcache = Artisan::call('config:cache');
        $cacheclear = Artisan::call('cache:clear');
        //dar permisos de lectura y escritura a la carpeta storage
        $chmod = new Process(['chmod', '-R', '777', base_path('storage')]);
        $chmod->run();
        //dar permissos de ejecucion a la carpeta bin
        $chmod = new Process(['chmod', '+x', base_path('bin'), '-R']);
        $chmod->run();
        return json_encode($configcache);
    }

    public function composerInstall()
    {
        $process = new Process(
            ['composer', 'install', '--no-interaction', '--working-dir=' . base_path()],
            null,
            ['COMPOSER_HOME' => base_path('.composer')]
        );
        $process->run();
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        $output = $process->getOutput();

        $chmod = new Process(['chmod', '-R', '777', base_path('vendor/mpdf/mpdf')]);
        $chmod->run();

        return json_encode($output);
    }

    public function keygen() {}
}
