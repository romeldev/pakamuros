<?php

namespace Modules\Susalud\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AcreditarPacientes extends Command
{
    protected $signature = 'susalud:acreditar-pacientes';

    protected $description = 'Acreditar pacientes con atenciones para el dia actual';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $start = timerStart();

        $this->call('susalud:registrar-acreditaciones');

        $duration = timerEnd($start, 's') . " seg.";
        Log::channel('slack')->debug("✅ Registro de acreditaciones ejecutado", ["duracion" => $duration]);

        $start = timerStart();

        $this->call('susalud:autorizar-acreditaciones');

        $duration = timerEnd($start, 's') . " seg.";
        Log::channel('slack')->debug("🕔 Autorizacion de acreditaciones programado", ["duracion" => $duration]);

        return self::SUCCESS;
    }
}
