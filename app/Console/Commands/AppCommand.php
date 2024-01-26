<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Modules\General\Models\TareaProgramada;

class AppCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Execute the scheduled tasks of the app';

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
     * @return int
     */
    public function handle()
    {
        $now = Carbon::now();
        $this->info($now->format('H:i') . ':00'. ' - Ejecutando tareas programadas');
        foreach (TareaProgramada::where('TiempoEjecucion', $now->format('H:i') . ':00')->get() as $task) {
            if ($task->DiaEjecucion && $task->DiaEjecucion != $now->dayOfWeek) continue;
            try {
                Artisan::call($task->Class);

                $task->Output = Artisan::output();
                $task->UltimaEjecucion = $now;
                $task->save();
                $task->detalles()->create([
                    'Output' => $task->Output
                ]);
            } catch (\Exception $e) {
                $task->Output = $e->getMessage();
                $task->save();
                $task->detalles()->create([
                    'Output' => $task->Output
                ]);
            }
        }
    }
}
