<?php

namespace App\Http\Controllers;

use App\Facades\Stopwatch;
use Modules\Firma\Http\Controllers\FirmaController;
use App\Services\ToolkitService;
use Illuminate\Support\Facades\Log;

class TestController extends Controller
{
    public function index()
    {
        // Log::info('TestController index method called');
        // Log::channel('dev')->info('Hello world');
        // Log::channel('slack')->debug('Prueba debug slack: '.now());
        // Log::channel('slack')->emergency('Prueba emergency slack: '.now());
        // Log::channel('slack')->error('Prueba error slack: '.now());
        // Log::channel('slack')->warning('Prueba warning slack: '.now());
        // Log::channel('slack')->info('Prueba info slack: '.now());

        $start = timerStart();
        sleep(2);
        $duration = timerEnd($start, 'h');

        dd("ok", $duration);
    }
}
