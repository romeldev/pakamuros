<?php

namespace Modules\Log\Jobs;

use App\SIGH\Models\Common\Auditoria;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class RegAudit implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $action;
    public $resource;
    public $record;
    public $user;
    public $payload;
    public $device;
    public $created_at;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($action, $resource, $record, $user, $payload=null, $device=null)
    {
        $this->onQueue('audit');

        // REQUIRED: resource, record, action, user

        if($action) {
            $this->action = $action;
        }else {
            throw new \Exception('audit: action is required');
        }

        if($resource) {
            $this->resource = $resource;
        }else {
            throw new \Exception('audit: resource is required');
        }

        if($record) {
            $this->record = $record;
        }else {
            throw new \Exception('audit: record is required');
        }

        if($user) {
            $this->user = $user;
        }else {
            throw new \Exception('audit: user is required');
        }

        // OPTIONAL: device, payload

        $this->payload = $payload;

        $this->device = $device;

        $this->created_at = now()->toIso8601String();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            Auditoria::create([
                'Accion' => $this->action,
                'Tabla' => $this->resource,
                'IdRegistro' => $this->record,
                'IdEmpleado' => $this->user,
                'Payload' => $this->payload,
                'nombrePc' => $this->device,
                'FechaHora' => Carbon::parse($this->created_at),
            ]);

        } catch (\Throwable $e) {
            Log::error('RegAudit', ['error' => $e->getMessage()]);
        }
    }
}
